<?php
get_header(); 
$trainingProgram = getTrainingProgram ();

?>
<section class="container my-4 p-5">
 <h1><?php _e('תוכנית אימונים'); ?></h1>
<?php
if(empty($trainingProgram['items'])) {
?>
<div class="alert alert danger"><?php _e('תכנית האימונים שלך ריקה. רוצה'); ?> <a href="<?php echo site_url(); ?>/training-type/resistance/"><?php _e('להוסיף תרגילים'); ?>?</a></div>
<?php    
}
else {
?>
<?php wp_nonce_field(); ?>
<table id="wo-program-list-table" class="wo-program-list table row-border" width="100%" data-ajax-url="<?php echo admin_url( 'admin-ajax.php' ); ?>">
    <thead>
       <tr>
            <th>
                <?php _e('שם');?>: 
                <input class="data-update" value="<?php echo $trainingProgram['details']['name']; ?>" type="text" name="name" id="name" />
            </th>
            <th>
                <?php _e('תאריך'); ?>: 
                <input class="data-update" type="date" value="<?php echo $trainingProgram['details']['date']; ?>" id="date" name="date" />
            </th>
            <th colspan="3">
                <?php _e('מטרות'); ?>: 
                <textarea cols="45" rows="4" class="data-update" type="text" id="goal" name="goal"><?php echo $trainingProgram['details']['goal']; ?></textarea>
            </th>
        </tr>
    </thead>
    <?php 
    foreach ($trainingProgram['items'] as $term_id => $xr_items) {
        $bodypart = get_term($term_id,'body-section');
        if(isset($bodypart -> term_id)) {
            $tbodyId = $bodypart -> term_id;
            $bodyPartName = $bodypart -> name;
        }
        else {
            $tbodyId = 'rogue';
            $bodyPartName = 'לא מסווג';
        }
        ?>
    <tbody id="bodypart-title-<?php echo $tbodyId; ?>" class="program_tbody">
        <tr>
            <th colspan="5">
                <strong><?php _e($bodyPartName); ?></strong>
            </th>
        </tr>
        <tr>
            <th><?php _e('שם התרגיל'); ?></th>
            <th><?php _e('סטים/זמן'); ?></th>
            <th><?php _e('חזרות'); ?></th>
            <th class="comments"><?php _e('הערות'); ?></th>
            <th>&nbsp;</th>
        </tr>
        <?php
            
        foreach ($xr_items as $key => $item) {
            ?>
        <tr class="itemline" data-belogns2bodypart="<?php echo $term_id; ?>" id="itemline<?php echo $key; ?>">
            <td><?php echo $item['img_html']; ?><br /><?php echo $item['title']; ?></td>
            <td><input name="sets" class="data-update" type="number" value="<?php echo $item['sets']; ?>" id="sets<?php echo $key; ?>" /></td>
            <td><input name="reps" class="data-update" type="number" value="<?php echo $item['reps']; ?>" id="reps<?php echo $key; ?>" /></td>
            <td><textarea name="comment" class="data-update" id="comment-<?php echo $key; ?>" rows="4"><?php echo $item['comment']; ?></textarea></td>
            <td><i class="xr_remove fa-duotone fa-thin fa-xl fa-remove"></i></td>
        </tr>
        <?php
        }
    ?>
    </tbody>
    <?php
    }
    ?>
    
</table>
<a class="btn btn-primary" href="<?php echo site_url(); ?>/wo-pdf/" class="btn btn-success my-3" id="updat-program"><?php _e('רוצה להדפיס'); ?></a>
<?php } ?>
</section>
<?php get_footer(); ?>