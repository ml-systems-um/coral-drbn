<?php
  /*
  **************************************************************************************************************************
  ** CORAL Resources Module v. 1.0
  **
  ** Copyright (c) 2010 University of Notre Dame
  **
  ** This file is part of CORAL.
  **
  ** CORAL is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.
  **
  ** CORAL is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the GNU General Public License for more details.
  **
  ** You should have received a copy of the GNU General Public License along with CORAL.  If not, see <http://www.gnu.org/licenses/>.
  **
  **************************************************************************************************************************
  */
  // Increase memory due to large sized reports


  ini_set('max_execution_time', 1000);
  ini_set("default_socket_timeout", 1000);
  ini_set('memory_limit', '256M');
  // Define the MODULE base directory, ending with |/|.
  define('BASE_DIR', dirname(__FILE__) . '/');
  define('ADMIN_DIR', BASE_DIR . 'admin/');
  define('CLASSES_DIR', ADMIN_DIR . 'classes/');
  define('INTERFACES_DIR', ADMIN_DIR . 'interfaces/');

  require_once(BASE_DIR."../common/Autoloader.php");
  //Temporary holding place for functions that used to be in this file; I would like to move/get rid of these, so I'm slide them away and working them out.
  require_once(BASE_DIR."Directory_Functions.php");
  require_once(BASE_DIR."Common_Directory_Functions.php");


  // Verify the language of the browser
  use common\Languages;
  $language = new Languages();
  $language->bindLanguage();
?>

