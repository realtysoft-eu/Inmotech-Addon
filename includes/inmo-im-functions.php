<?php
//add filter for parse get params functionality to filter etc with project_id.. 
add_filter('modify_parseGetParams', function($args, $atts, $post_id) {
    
    if(isset($_GET['project_id'])) {
        $args['project_id'] = $_GET['project_id'];
    }
    if( isset($atts['project_id']) && !empty($atts['project_id']) && empty($args['project_id']) ){
        $args['project_id'] = $atts['project_id'];
    }

    return $args;

}, 10, 3);


//shortcode: [im_field_project_id label="Project ID"]
add_shortcode('im_field_project_id', 'im_field_project_id_func');
function im_field_project_id_func( $atts ){

    $project_id_label = ( !empty(getlabels('project_id')) ) ? getlabels('project_id') : "Project ID";
    $label = ( isset($atts['label']) && !empty($atts['label']) ) ? $atts['label'] : $project_id_label;

    $project_id_selected_value = ( isset($_REQUEST['project_id']) && !empty($_REQUEST['project_id']) ) ? $_REQUEST['project_id'] : "";

    $field = '<input type="text" placeholder="'.$label.'" id="project_id" name="project_id" value="'.$project_id_selected_value.'">';
    return $field;

}


//admin page for project id addon.. 
add_action( 'admin_menu', 'inmotech_im_project_plugin_page' );
function inmotech_im_project_plugin_page() {

  add_menu_page( 
    'Inmotech Addon (Project ID)',
    'Inmotech Addon (Project ID)',
    'manage_options',
    'inmotech-im-project',
    'inmolink_im_projectid_page_func'
  );

}

function inmolink_im_projectid_page_func() {
  
  ?>
  <div class="wrap">
      <h1>Inmotech Addon (Project ID)</h1> 
      <p><b>Shortcode for field:</b> <BR>[im_field_project_id label="Project ID"]</p>
  </div>
  <?php 

}