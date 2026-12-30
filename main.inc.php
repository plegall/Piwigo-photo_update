<?php
/*
Plugin Name: Photo Update
Version: auto
Description: Update a photo with a new file
Plugin URI: http://piwigo.org/ext/extension_view.php?eid=
Author: plg
Author URI: http://le-gall.net/pierrick
*/

if (!defined('PHPWG_ROOT_PATH'))
{
  die('Hacking attempt!');
}

// +-----------------------------------------------------------------------+
// | Define plugin constants                                               |
// +-----------------------------------------------------------------------+

define('PHOTO_UPDATE_ID', basename(dirname(__FILE__)));
define('PHOTO_UPDATE_PATH', PHPWG_PLUGINS_PATH . PHOTO_UPDATE_ID . '/');

// +-----------------------------------------------------------------------+
// | Add event handlers                                                    |
// +-----------------------------------------------------------------------+

add_event_handler('init', 'photo_update_init');
function photo_update_init()
{
  load_language('plugin.lang', PHOTO_UPDATE_PATH);
}

add_event_handler('tabsheet_before_select','photo_update_add_tab', 50, 2);
function photo_update_add_tab($sheets, $id)
{  
  if ($id == 'photo')
  {
    $sheets['update'] = array(
      'caption' => l10n('Update'),
      'url' => get_root_url().'admin.php?page=plugin-photo_update-'.$_GET['image_id'],
      );
  }
  
  return $sheets;
}

// +-----------------------------------------------------------------------+
// | Functions                                                             |
// +-----------------------------------------------------------------------+

/**
 * A representative picture is displayed directly by the web browser: only
 * picture extensions are accepted and the content must be a real picture.
 *
 * @param string $source_filepath
 * @param string $original_filename
 * @return bool
 */
function photo_update_is_valid_representative($source_filepath, $original_filename)
{
  global $conf;

  if (!in_array(strtolower(get_extension($original_filename)), $conf['picture_ext']))
  {
    return false;
  }

  return false !== @getimagesize($source_filepath);
}

/**
 * Piwigo does not change the path of a photo when its main file is updated: the
 * new file must have the same extension, or an equivalent one.
 *
 * @param string $path
 * @return string[]
 */
function photo_update_get_main_extensions($path)
{
  $extension = strtolower(get_extension($path));

  foreach (array(array('jpg', 'jpeg'), array('tif', 'tiff')) as $equivalents)
  {
    if (in_array($extension, $equivalents))
    {
      return $equivalents;
    }
  }

  return array($extension);
}
?>
