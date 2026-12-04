<?php

	namespace resources;
  use common\MenuItem;

	class Header extends \common\Header {
    public function __construct(string $pageTitle = '') {
      parent::__construct();
      $this->pageTitle = $pageTitle;
      $this->moduleName = _("Resources");
      $this->homePageText = _("Home");
      $this->setMenu();
      $this->display();
    }

    private function setMenu(): void {
      $this->menuItems = [
        'index' => new MenuItem([
          'text' => _("Home"),
          'url' => 'index.php',
        ]),
        'new' => new MenuItem([
          'text' => _("New Resource"),
          'action' => "javascript:myDialog('ajax_forms.php?action=getNewResourceForm',1000,1000)",
          'id' => 'newResource',
          'classes' => ['thickbox'],
        ]),
        'queue' => new MenuItem([
          'text' => _("My Queue"),
          'url' => 'queue.php',
        ]),
        'import' => new MenuItem([
          'text' => _("File Import"),
          'url' => 'import.php',
        ]),
        'ebsco_kb' => new MenuItem([
          'url' => 'ebsco_kb.php',
          'text' => _("EBSCO Kb"),
        ]),
        'dashboards' => new MenuItem([
          'url' => 'dashboard_menu.php',
          'text' => _("Dashboards"),
        ]),
        'admin' => new MenuItem([
          'url' => 'admin.php',
          'text' => _("Admin"),
        ]),
      ];
    }

	}
