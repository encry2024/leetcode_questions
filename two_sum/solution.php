<?php

class Solution {
    /**
     * @param Integer[] $nums
     * @param Integer $target
     * @return Integer[]
     */
    function twoSum($nums, $target) {
        $dic = [];

        foreach($nums as $key => $value) {
            if (isset($dic[$nums[$key]])) {
                return [$dic[$nums[$key]], $key];
            }

            $dic[$target - $value] = $key;
        }
        
        return [];
    }
}

$solution = new Solution();
print_r($solution->twoSum([2,7,11,15], 9)); // Output: [0, 1]
