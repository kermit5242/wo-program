<?php
/* Cart Class */

class Training_program implements Iterator, Countable {
    protected $items = array(); //Protected in case another cart will be derived from this one
    protected $xr_ids = array();
    protected $position = 0;

    protected $program_user;
    protected $program_date;
    protected $program_comments;
    protected $program_user_goals;

    
    public static function is_empty() {
        return(empty(self::items));
    }

    /* Update an item*/
    public function update_item($item_id, $sets = 4, $reps = 10, $resistance = '', $comments = '') {
        // Throw an exception if there's no id:
        if (!$item_id) throw new Exception('The program requires items with unique ID values.');
        // Need the item id:
        //$item = new Item($item_id);
        // Add or update:
        if (!isset($this -> items[$item_id]) || ('' == $this -> items[$item_id])) {
            $this -> xr_ids[] = $item_id;
        }
        $this -> items[$item_id] = array('id' => $item_id, 'sets' => $sets, 'reps' => $reps, 'resistance' => $resistance, 'comments' => $comments);
    } // End of addItem() method.

    /* Delete an item */
    public function delete_item($id) { /* Return the value of unique items in the program - I.e. - one of each exercises */
        if (isset($this->items[$id])) {
            /* Remove the exercise from the exercises array */
            unset($this->items[$id]);
            /* Remove the exercise from the IDs array in 3 steps: */
            $index = array_search($id, $this -> ids); /* Get the exercise index  */
            /*unset($this -> ids[$index]); // Remove this index
            $this->ids = array_values($this->ids); /* Reconstruct the exercise ids array to avoid 'holes' */
            die();
        }
    }

    public function get_items() {
        return $this -> items;
    }

    public function get_program_user() {
        return $this -> program_user;
    }

    public function get_program_date() {
        return $this -> program_date;
    }

    public function get_program_user_goals() {
        return $this -> program_user_goals;
    }

    public function get_program_comments () {
        return $this -> program_comments;
    }

    public function set_program_user($program_user) {
        $this -> program_user = $program_user;
    }

    public function set_program_date($program_date) {
        $this -> program_date = $program_date;
    }

    public function set_program_user_goals($program_user_goals) {
        $this -> program_user_goals = $program_user_goals;
    }

    public function set_program_comments ($program_comments) {
        $this -> program_comments = $program_comments;
    }

    /**
     * Return the current element
     * @link http://php.net/manual/en/iterator.current.php
     * @return mixed Can return any type.
     * @since 5.0.0
     */
    public function current() {
        $index = $this -> ids[$this -> position];
        return $this -> items[$index];
    }

    /**
     * Move forward to next element
     * @link http://php.net/manual/en/iterator.next.php
     * @return void Any returned value is ignored.
     * @since 5.0.0
     */
    public function next() {
        // TODO: Implement next() method.
        $this -> position++;
    }

    /**
     * Return the key of the current element
     * @link http://php.net/manual/en/iterator.key.php
     * @return mixed scalar on success, or null on failure.
     * @since 5.0.0
     */
    public function key() {
        // TODO: Implement key() method.
        return $this -> position;
    }

    /**
     * Checks if current position is valid
     * @link http://php.net/manual/en/iterator.valid.php
     * @return boolean The return value will be casted to boolean and then evaluated.
     * Returns true on success or false on failure.
     * @since 5.0.0
     */
    public function valid() {
        return (isset($this -> ids[$this -> position]));
    }

    /**
     * Rewind the Iterator to the first element
     * @link http://php.net/manual/en/iterator.rewind.php
     * @return void Any returned value is ignored.
     * @since 5.0.0
     */
    public function rewind() {
        $this -> position = 0;
    }

    /**
     * Count elements of an object
     * @link http://php.net/manual/en/countable.count.php
     * @return int The custom count as an integer.
     * </p>
     * <p>
     * The return value is cast to an integer.
     * @since 5.1.0
     */
    public function count() {
        return count($this -> items);
    }
}
?>