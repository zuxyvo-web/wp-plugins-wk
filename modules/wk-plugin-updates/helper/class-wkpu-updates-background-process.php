<?php
/**
 * Abstract WKPU_Updates_Background_Process class.
 *
 * Uses https://github.com/A5hleyRich/wp-background-processing to handle DB updates in the background.
 *
 * @package WK Plugin Updates
 */

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

if ( ! class_exists( 'WKPU_Async_Request', false ) ) {
	include_once __DIR__ . '/class-wkpu-async-request.php';
}

if ( ! class_exists( 'WKPU_Background_Process', false ) ) {
	include_once __DIR__ . '/class-wkpu-background-process.php';
}

/**
 * WKPU_Updates_Background_Process class.
 */
abstract class WKPU_Updates_Background_Process extends WKPU_Background_Process {
	/**
	 * Is queue empty.
	 *
	 * @return bool
	 */
	protected function is_queue_empty() {
		global $wpdb;
		$wpdb_obj = $wpdb;

		// Sanitize table and column names.
		$table  = is_multisite() ? $wpdb_obj->sitemeta : $wpdb_obj->options;
		$column = is_multisite() ? 'meta_key' : 'option_name';

		$key = $wpdb_obj->esc_like( $this->identifier . '_batch_' ) . '%';

		// Use prepare only for the dynamic value.
		$sql = $wpdb_obj->prepare( "SELECT COUNT(*) FROM {$table} WHERE {$column} LIKE %s", $key );

		// Execute the query and get the result.
		$count = $wpdb_obj->get_var( $sql );

		return ! ( $count > 0 );
	}


	/**
	 * Get batch.
	 *
	 * @return stdClass Return the first batch from the queue.
	 */
	protected function get_batch() {
		global $wpdb;
		$wpdb_obj = $wpdb;

		// Sanitize table and column names.
		$table        = is_multisite() ? $wpdb_obj->sitemeta : $wpdb_obj->options;
		$column       = is_multisite() ? 'meta_key' : 'option_name';
		$key_column   = is_multisite() ? 'meta_id' : 'option_id';
		$value_column = is_multisite() ? 'meta_value' : 'option_value';

		// Prepare the key for LIKE search.
		$key = $wpdb_obj->esc_like( $this->identifier . '_batch_' ) . '%';

		// Prepare the SQL query with placeholders only for dynamic values.
		$sql = $wpdb_obj->prepare(
			"SELECT * FROM {$table} WHERE {$column} LIKE %s ORDER BY {$key_column} ASC LIMIT 1",
			$key
		);

		// Execute the query and get the result.
		$query = $wpdb_obj->get_row( $sql );

		// Handle the result and map to a batch object.
		$batch = new stdClass();
		if ( $query ) {
			$batch->key  = $query->$column;
			$batch->data = array_filter( (array) maybe_unserialize( $query->$value_column ) );
		}

		return $batch;
	}


	/**
	 * See if the batch limit has been exceeded.
	 *
	 * @return bool
	 */
	protected function batch_limit_exceeded() {
		return $this->time_exceeded() || $this->memory_exceeded();
	}

	/**
	 * Handle.
	 *
	 * Pass each queue item to the task handler, while remaining
	 * within server memory and time limit constraints.
	 */
	protected function handle() {
		$this->lock_process();
		do {
			$batch = $this->get_batch();

			foreach ( $batch->data as $key => $value ) {
				$task = $this->task( $value );

				if ( false !== $task ) {
					$batch->data[ $key ] = $task;
				} else {
					unset( $batch->data[ $key ] );
				}

				if ( $this->batch_limit_exceeded() ) {
					// Batch limits reached.
					break;
				}
			}

			// Update or delete current batch.
			if ( ! empty( $batch->data ) ) {
				$this->update( $batch->key, $batch->data );
			} else {
				$this->delete( $batch->key );
			}
		} while ( ! $this->batch_limit_exceeded() && ! $this->is_queue_empty() );

		$this->unlock_process();

		// Start next batch or complete process.
		if ( ! $this->is_queue_empty() ) {
			$this->dispatch();
		} else {
			$this->complete();
		}
	}

	/**
	 * Get memory limit.
	 *
	 * @return int
	 */
	protected function get_memory_limit() {
		if ( function_exists( 'ini_get' ) ) {
			$memory_limit = ini_get( 'memory_limit' );
		} else {
			// Sensible default.
			$memory_limit = '128M';
		}

		if ( ! $memory_limit || -1 === intval( $memory_limit ) ) {
			// Unlimited, set to 32GB.
			$memory_limit = '32G';
		}

		return wp_convert_hr_to_bytes( $memory_limit );
	}

	/**
	 * Schedule cron healthcheck.
	 *
	 * @param array $schedules Schedules.
	 * @return array
	 */
	public function schedule_cron_healthcheck( $schedules ) {
		$interval = apply_filters( $this->identifier . '_cron_interval', 5 );

		if ( property_exists( $this, 'cron_interval' ) ) {
			$interval = apply_filters( $this->identifier . '_cron_interval', $this->cron_interval );
		}

		// Adds every 5 minutes to the existing schedules.
		$schedules[ $this->identifier . '_cron_interval' ] = array(
			'interval' => MINUTE_IN_SECONDS * $interval,
			/* translators: %d: interval */
			'display'  => sprintf( esc_html__( 'Every %d minutes', 'wkpu_updates' ), $interval ),
		);

		return $schedules;
	}

	/**
	 * Delete all batches.
	 *
	 * @return WC_Background_Process
	 */
	public function delete_all_batches() {
		global $wpdb;

		$wpdb_obj = $wpdb;

		// Sanitize table and column names.
		$table  = is_multisite() ? $wpdb_obj->sitemeta : $wpdb_obj->options;
		$column = is_multisite() ? 'meta_key' : 'option_name';

		$key = $wpdb_obj->esc_like( $this->identifier . '_batch_' ) . '%';

		// Use prepare only for the value and sanitize table/column names.
		$sql = $wpdb_obj->prepare( "DELETE FROM {$table} WHERE {$column} LIKE %s", $key );

		// Execute the query.
		$wpdb_obj->query( $sql );

		return $this;
	}


	/**
	 * Kill process.
	 *
	 * Stop processing queue items, clear cronjob and delete all batches.
	 */
	public function kill_process() {
		if ( ! $this->is_queue_empty() ) {
			$this->delete_all_batches();
			wp_clear_scheduled_hook( $this->cron_hook_identifier );
		}
	}


	/**
	 * Retrieves the unique identifier for the background process.
	 *
	 * The unique identifier is generated based on the query arguments provided to the background process.
	 *
	 * @return array The query arguments used to create the background process.
	 *
	 * @since 1.0.0
	 */
	public function get_identifier() {
		return $this->get_query_args();
	}
}
