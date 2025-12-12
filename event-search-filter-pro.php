<?php
function filter_all_events( $query_args, $sfid ) {
	// If the search form ID is 7496, apply the filter
	if( $sfid == 7496 || $sfid == 9504) {
		// Remove any date restrictions by including both past and future events
		$meta_query = array(
			'relation' => 'OR',
			array(
				'key' => '_EventStartDate',  // The start date of events
				'compare' => 'EXISTS',
			),
			array(
				'key' => '_EventEndDate',  // The end date of events
				'compare' => 'EXISTS',
			),
		);

		// Merge with existing meta queries
		if ( isset( $query_args['meta_query'] ) ) {
			$query_args['meta_query'][] = $meta_query;
		} else {
			$query_args['meta_query'] = $meta_query;
		}

		// Order by event start date, ascending, to list future events first
		$query_args['orderby'] = 'date'; // meta_value
	//	$query_args['meta_key'] = '_EventStartDate';
		$query_args['order'] = 'DESC';
	}

	return $query_args;
}
add_filter( 'sf_edit_query_args', 'filter_all_events', 20, 2 );

