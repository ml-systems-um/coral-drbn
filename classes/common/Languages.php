<?php
  namespace common;
  use \enums\Language;
	class Languages {

    private string $route = 'locale';
    private string $defaultLanguageCode = 'en_US';
    private array $languages = [];
    private string $selectedLanguage = '';
    /**
     * @author: Cesar Hernandez
     * getLanguage: This method return the name of the language according to the language code
     */

    public function __construct(){
      //add a default language.
      $this->languages[] = Language::en_US;
      $this->buildLanguagesArray();
      $this->setDefaultLanguage();
    }

    public function bindLanguage(): void {
      $GLOBALS['http_lang'] = $this->selectedLanguage;
      putenv("LC_ALL={$GLOBALS['http_lang']}");
      setlocale(LC_ALL, "{$GLOBALS['http_lang']}.utf8");
      bindtextdomain("messages", BASE_DIR."locale");
      textdomain("messages");
    }
    public function getSelectedLanguage(): string {
      return $this->selectedLanguage;
    }

    public function DisplayLanguageSelector(): void {
      echo '<select name="lang" id="lang" class="dropDownLang" aria-label="' . _('Language') . '">';
        foreach($this->languages as $language){
          $selected = ($language->name == $this->selectedLanguage) ? "selected" : "";
          echo "<option value='{$language->name}' {$selected}>{$language->value}</option>";
        }
      echo '</select>';
    }

    private function getBrowserLanguage(): string {
      $httpString = ($_SERVER['HTTP_ACCEPT_LANGUAGE']) ?? '';
      $httpSubString = substr($httpString, 0, 5);
      return str_replace('-', '_', $httpSubString);
    }

    private function setDefaultLanguage(): void {
      $browserLanguage = $this->getBrowserLanguage();
      $cookieLanguage = ($_COOKIE['lang']) ?? FALSE;
      $selectedLanguage = ($cookieLanguage) ?: $browserLanguage;
      $this->selectedLanguage = ($selectedLanguage == "") ? $this->defaultLanguageCode : $selectedLanguage;
    }

    private function buildLanguagesArray(): void {
      if(is_dir($this->route)){
        foreach(Language::cases() as $language){
          $languageDirectory = "{$this->route}/{$language->name}";
          if(is_dir($languageDirectory) && !in_array($language, $this->languages)){
            $this->languages[] = $language;
          }
        }
        sort($this->languages);
      } else {
        echo "<br>" . _("Invalid translation route!");
      }
    }
  }
