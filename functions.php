<?php

function getCoursesByLevel($courses, $level) {

    return array_filter($courses, function($course) use ($level) {

        return $course['category']['Level'] === $level;

    });

}

function getCourseSummaries($courses) {

    $summaries = [];

    foreach ($courses as $course) {

        $summaries[] = $course['title'] . " - " .
                       $course['category']['Level'] . " - " .
                       $course['category']['Length'];

    }

    return $summaries;

}

function getTotalWeeks($courses) {

    $total = 0;

    foreach ($courses as $course) {

        $length = $course['category']['Length'];

        $weeks = (int) filter_var($length, FILTER_SANITIZE_NUMBER_INT);

        $total += $weeks;

    }

    return $total;

}

function formatDuration($weeks) {

    return $weeks . " weeks";

}

?>
