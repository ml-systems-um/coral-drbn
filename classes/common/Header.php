<?php

	namespace common;
	class Header {
    private string $language;
    protected string $moduleName;
    protected string $homePageText;
    protected string $pageTitle;
    protected string $itemName;

    private string $currentPage;

    protected array $menuItems = [];

    public function __construct(){
      global $http_lang;
      $this->language = $http_lang;
      $this->currentPage = pathinfo($_SERVER['SCRIPT_NAME'], PATHINFO_BASENAME);
    }

    public function display(): void {
      $pageTitle = $this->getPageTitle();
      //$lang = str_replace('_', '-', $this->language->name);
      $lang = $this->language;
      echo <<<HTML
        <!DOCTYPE html>
          <html lang="{$lang}">
            <head>
              <meta charset="UTF-8">
              <meta name="viewport" content="width=device-width, initial-scale=1">
              <meta http-equiv="CACHE-CONTROL" CONTENT="public">
              <title>{$pageTitle}</title>
HTML;
      $this->displayModuleMenu();
    }

    public function setPageTitle(string $pageTitle): void {
      $this->pageTitle = $pageTitle;
    }

    public function setItemName(string $itemName): void {
      $this->itemName = $itemName;
    }

    private function getPageTitle(): string {
      $titleList[] = ($this->itemName) ?? FALSE;
      $titleList[] = ($this->pageTitle !== $this->homePageText) ? $this->pageTitle : FALSE;
      $titleList[] = $this->moduleName;
      $titleList[] = _("CORAL eRM");
      return implode(" - ", array_filter($titleList));
    }

    private function displayModuleMenu() : void {
      echo '<button class="btn menu-toggle" id="tools-toggle" type="button" aria-expanded="false" aria-controls="tools">'._("Tools").'</button>';
      echo "<ul class='nav' id='tools'>";
      foreach($this->menuItems as $item) {
        if($item->getAction()){
          $href = "javascript:void(0)";
          $extraAttributes = "onclick='{$item->getAction()}'";
        } else {
          $target = ($item->getTarget() == '_blank') ? getTarget() : "";
          $ariaCurrent = ($item->getURL() == $this->currentPage) ? "aria-current='page'" : "";
          $href = $item->getURL();
          $extraAttributes = "{$ariaCurrent} {$target}";
        }

        echo "<li><a href='{$href}' {$item->getID()} {$item->getClasses()} {$extraAttributes}>{$item->getText()}</a></li>";
      }
      echo "</ul>";
    }
	}
