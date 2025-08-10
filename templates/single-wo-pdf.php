<?php
$trainingProgram = getTrainingProgram ();
?>
<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]>      <html class="no-js"> <!--<![endif]-->
<html>
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<title><?php _e('תכנית אימונים'); ?></title>
		<meta name="description" content="">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<style>
            * {
                -webkit-print-color-adjust: exact !important;   /* Chrome, Safari 6 – 15.3, Edge */
                print-color-adjust: exact !important;           /* Firefox 97+, Safari 15.4+ */
            }
            html { margin: 0px}
			body {
				font-family: 'Assistant', sans-serif;
  				color: var(--color-text);
				direction: rtl;
				text-align: right;
            }
			.page {
				font-size: 14px;
    			line-height: 1.8;
    			max-width: 820px;
			}
			h1 {
				display: flex;
				justify-content: space-between;
				align-items: center;
				border-bottom: 2px solid #333;
				margin: 20px 0 0;
				padding: 0 0 20px;
			}
            h2 {
                font-size: 16px;
            }
            h3 {
                font-size: 16px;
                color: var(--titlecolor);
            }
            h5 {
                margin: 0;
                line-height: 1.4;
            }
            div, p, article {
                font-family: Poppins, sans-serif;
            }
            
            .table-wrapper {
                margin: 0 10px;
            }
			
            table {
                font-size: 12px;
                border-spacing: 0;
                width: 100%;
            }
            
            table th, table td {
                padding: 10px 20px;
            }
			table tbody th {
				border-top: 1px solid #333;
			}
            table thead th {
                white-space: nowrap;
            }
            
            @page { 
                margin: 0px; 
                size: A4 portrait;
                marks: none;
            }
        </style>
	</head>
	<body>
		<div class="page">
			<h1 class="title">
				<?php _e('תוכנית אימונים'); ?>
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-yellow-ribbon-3.png" class="img-responsive logo" width="90px" alt="<?php bloginfo('name'); ?>" />
			</h1>
		<?php
			if(empty($trainingProgram['items'])) {
			?>
			<div class="alert alert danger"><?php _e('תכנית האימונים שלך ריקה. רוצה'); ?> <a href="<?php echo site_url(); ?>/training-type/resistance/"><?php _e('להוסיף תרגילים'); ?>?</a></div>
			<?php    
			}
			else {
			?>
			<table class="second print_program table row-border" width="100%">
				<thead>
					<tr>
						<th>
							<?php _e('שם');?>: 
							<?php echo $trainingProgram['details']['name']; ?>
						</th>
						<th>
							<?php _e('תאריך'); ?>: 
							<?php echo $trainingProgram['details']['date']; ?>
						</th>
						<th>
							<?php _e('מטרות'); ?>: 
							<?php echo $trainingProgram['details']['goal']; ?>
						</th>
						<th>&nbsp;</th>
						<th>&nbsp;</th>
					</tr>
				</thead>
				<thead>
					<tr>
						<th><?php _e('תרגיל'); ?></th>
						<th><?php _e('סטים/זמן'); ?></th>
						<th><?php _e('חזרות'); ?></th>
						<th class="comments"><?php _e('הערות'); ?></th>
						<th>&nbsp;</th>
					</tr>
				</thead>
				<tbody id="program_tbody">
					
					<?php 
					foreach ($trainingProgram['items'] as $term_id => $xr_items) {
						$bodypart = get_term($term_id,'body-section');
						if(isset($bodypart -> term_id)) {
					?>
					<tr id="bodypart-title<?php echo $bodypart -> term_id; ?>">
						<th><?php echo (isset($bodypart -> name))?$bodypart -> name:'לא מסווג';; ?></th>
						<th>&nbsp;</th>
						<th>&nbsp;</th>
						<th>&nbsp;</th>
						<th>&nbsp;</th>
					</tr>
					<?php
					}
					foreach ($xr_items as $key => $item) {
						?>
					<tr class="itemline" data-belogns2bodypart="<?php echo $term_id; ?>" id="itemline<?php echo $key; ?>">
						<td><?php echo $item['img_html']; ?><br /><?php echo $item['title']; ?></td>
						<td><?php echo $item['sets']; ?></td>
						<td><?php echo $item['reps']; ?></td>
						<td><?php echo $item['comment']; ?></td>
						<td><i class="xr_remove fa-duotone fa-thin fa-xl fa-remove"></i></td>
					</tr>
					<?php
					}
				}
				?>
				</tbody>
			</table>
		</div>
		<script>
            window.onload = function () {
                window.print();
            }
        </script>
	</body>
</html>
<?php
}

 ?>