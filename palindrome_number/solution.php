<?php

class Solution {
    /**
     * @param Integer $x
     * @return Boolean
     */
    function isPalindrome($x) {
        if ($x < 0 || ($x % 10 === 0 && $x !== 0)) return false;

        $reverse = 0;

        while ($x > $reverse) {
            $reverse = $reverse * 10 + $x % 10;

            $x = (int) ($x / 10);
        }

        return $x === $reverse || $x === (int) ($reverse / 10);
    }
}