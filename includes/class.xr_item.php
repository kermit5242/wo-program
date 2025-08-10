<?php
/* Exercise Item Class */
class Xr_item {
    protected $id;
    protected $name;
    protected $price;

    public function __construct($id)	{
        $this -> id = $id;
        $this -> title = get_the_title($id);
        $this -> image = get_the_post_thumbnail($id, 'print_program');
        $this -> permalink = get_permalink($id);
    }

    // Method that returns the ID:
    public function get_id()	{
        return $this -> id;
    }

    // Method that returns total reps:
    public function get_title() {
        return $this -> title;
    }

    // Method that returns total sets:
    public function get_img_string() {
        return $this -> image;
    }

    // Method that returns resistance (kg):
    public function get_bodypart_id() {
        $bodypart = wp_get_post_terms($this -> id, 'body-section');
        return $bodypart[0] -> term_id;
    }

    public function get_permalink() {
        return $this -> permalink;
    }
}
?>