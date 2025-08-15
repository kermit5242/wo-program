<?php
/*
 Plugin Name: ZOOG Interactive Manage Workout Program
 Plugin URI: http://wwz.co.il
 Description: Manage your working program
 Author: ZOOG. Based on the principle of a shopping cart where you can add or remove an exercise from your workout, save and print it. Base on this Tutorial: https://www.peachpit.com/articles/article.aspx?p=1962481
 Version: 1.0.0
 Author URI: http://www.wwz.co.il
 */

define( 'WZ_A2PW_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
require_once( WZ_A2PW_PLUGIN_DIR . 'includes/class.session.php' );

function wz_add2program_scripts () {
    wp_enqueue_script('wz_add2program_scripts', plugin_dir_url( __FILE__ ). 'assets/manage_program.js?ver=2', false, true);
    wp_enqueue_style('wz_add2program_style', plugin_dir_url( __FILE__ ) . 'assets/manage_program.css');
}

function createWorkoutProgramSession($execises, $date, $name='', $goal='', $comment='') {
  $trainingProgram = [
    'exercises' => $execises,
    'date' => $date,
    'name' => $name,
    'goal' => $goal,
    'comment' => $comment
  ];
  Session::write('training_program', $trainingProgram);
}

function initWoProgram(){
  session_start();
  add_image_size('print_program', 340, 100, false);
  add_action('wp_enqueue_scripts', 'wz_add2program_scripts');
  if(!Session::read('training_program')) {
    createWorkoutProgramSession([],date('j n Y'));
  }
  handleAjaxCalls();
}

function getTrainingProgramItems () {
  if (!$training_program = Session::read('training_program')) {
      return false;
  }
  return $training_program['exercises'];
}

function handleAjaxCalls() {
  add_action( "wp_ajax_nopriv_receiveData",'receiveData');
  add_action( "wp_ajax_receiveData",'receiveData');
  add_action( "wp_ajax_nopriv_receiveXr",'receiveXr');
  add_action( "wp_ajax_receiveXr",'receiveXr');
}

function receiveData() {
  $nonce = $_POST['add2programNonce'];
  //if (!wp_verify_nonce($nonce,'_wpnonce')) exit(json_encode('["error"=>"you should not be here'.$nonce.']'));
  $data2upate     = sanitize_text_field($_POST['data2upate']);
  $value2update   = sanitize_text_field($_POST['value2update']);
  updateProgram($data2upate, $value2update);
  die(json_encode([
    'data2update'    => $data2upate,
    'value2update'  => $value2update
  ]));
}

function receiveXr() {
  $nonce = $_POST['add2programNonce'];
  //if (!wp_verify_nonce($nonce,'_wpnonce')) exit(json_encode('["error"=>"you should not be here'.$nonce.']'));
  $data2upate     = sanitize_text_field($_POST['data2upate']);
  $value2update   = sanitize_text_field($_POST['value2update']);
  $xr_id          = sanitize_text_field($_POST['xrid']);
  $action         = sanitize_text_field($_POST['program_action']);
  switch($action) {
    case 'update':
      updateExercise($xr_id, $data2upate, $value2update);
      break;
    case 'add':
      addExercise($xr_id);
    case 'delete':
      deleteExercise($xr_id);
    default:
      1;
  }
  updateExercise($xr_id, $data2upate, $value2update);
  die(json_encode([
    'data2update'   => $data2upate,
    'value2update'  => $value2update,
    'xr-id'         => $xr_id
  ]));
}

function addExercise($id, $xrObj = '') {
  session_start();
  $trainingProgram = getTrainingProgramArray ();
  $exercises = $trainingProgram['exercises'];
  $exercises[$id] = [
    'reps'  => (isset($xrObj['reps']))?$xrObj['reps']:12,
    'sets'  => (isset($xrObj['sets']))?$xrObj['sets']:4,
    'comment' => (isset($xrObj['comment']))?$xrObj['comment']:''
  ];
  $trainingProgram['exercises'] = $exercises;
  Session::write('training_program', $trainingProgram);
  dd(Session::read('training_program'));
}

function deleteExercise($id) {
  $trainingProgram = getTrainingProgramArray ();
  $exercises = $trainingProgram['exercises'];
  if (isset($exercises[$id])) {
    unset($exercises[$id]);
  };
  $trainingProgram['exercises'] = $exercises;
  Session::write('training_program', $trainingProgram);
}

function updateExercise($xr_id, $key, $value) {
  $trainingProgram = getTrainingProgramArray ();
  if (isset($trainingProgram['exercises'][$xr_id])) {
    $trainingProgram['exercises'][$xr_id][$key] = $value;
    Session::write('training_program', $trainingProgram);
  }
}

function resetProgram() {
  updateProgram('reset');
}

function updateProgram($key, $value='') {
  $trainingProgram = getTrainingProgramArray ();
  $trainingProgram[$key] = $value;
  Session::write('training_program', $trainingProgram);
}

function getTrainingProgramArray () {
  session_start();
  if (!$training_program = Session::read('training_program')) {
    createWorkoutProgramSession([],date('j-n-Y'));
  }
  return $training_program;  // training_program_items;
}

function getTrainingProgram() {
  $training_program = getTrainingProgramArray();
  $expandedProgramArray = [];
  $bodySections = [];
  foreach ($training_program['exercises'] as $xr_id => $xr_item_line) {
        if ($xr_item = get_post($xr_id)) {
          $xr_item_line['title']        = $xr_item -> post_title;
          $xr_item_line['img_html']     = get_the_post_thumbnail($xr_id,'print_program');
          $bodypart = wp_get_post_terms($xr_id, 'body-section');
          $xr_item_line['bodypart_id']  = (isset($bodypart[0]))?$bodypart[0] -> term_id:'לא מסווג';
          $xr_item_line['permalink']    = get_permalink($xr_id);
          $bodySections[$xr_item_line['bodypart_id']][$xr_id] = $xr_item_line;
        }
    }
    $training_program_details   = [
      'name' => $training_program['name'],
      'date' => $training_program['date'],
      'goal' => $training_program['goal'],
      'comment' => $training_program['comment']
    ];
    $expandedProgramArray = array(
        'details'   => $training_program_details,
        'items'     => $bodySections
    );
    return $expandedProgramArray;  // training_program_items;
}

//Init plugin
add_action('init','initWoProgram'); 


//Load template files
function load_wo_template_file($template) {
    // Check if the current post type is 'newtype'
    if (is_page('wo-program')) {
        // Define the path to your custom template
        $plugin_template = WZ_A2PW_PLUGIN_DIR . 'templates/single-wo-program.php';
    }
    else if (is_page('wo-pdf')) {
        // Define the path to your custom template
        $plugin_template = WZ_A2PW_PLUGIN_DIR . 'templates/single-wo-pdf.php';
    }
    // Check if the custom template exists
    if (isset($plugin_template) && file_exists($plugin_template)) {
        return $plugin_template;
    }
    // Return the default template if not 'newtype' or template doesn't exist
    return $template;
}
add_filter('template_include', 'load_wo_template_file');

?>