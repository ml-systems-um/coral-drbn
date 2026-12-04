<?php

	namespace common;

	class MenuItem {
    private string|bool $action = FALSE;
    private string $classes = "";
    private string $id = "";
    private string $target = "";
    private string $text = "";
    private string $url = "";

    public function __construct(array $data = []){
      if(isset($data['action'])){
        $this->setAction($data['action']);
      }

      if(isset($data['classes'])){
        $this->setClasses($data['classes']);
      }

      if(isset($data['id'])){
        $this->setID($data['id']);
      }

      if(isset($data['target'])){
        $this->setTarget($data['target']);
      }

      if(isset($data['text'])){
        $this->setText($data['text']);
      }

      if(isset($data['url'])){
        $this->setURL($data['url']);
      }
    }

    public function setAction(string $action): void {
      $this->action = $action;
    }
    public function setURL(string $url): void {
      $this->url = $url;
    }

    public function setClasses(string|array $classes): void {
      $this->classes = (is_array($classes)) ? implode(",", $classes) : $classes;
    }

    public function setID(string $id): void {
      $this->id = $id;
    }

    public function setText(string $text): void {
      $this->text = $text;
    }

    public function setTarget(string $target): void {
      $this->target = $target;
    }

    public function getID(): string {
      return ($this->id !== '') ? "id='{$this->id}'" : "";
    }

    public function getClasses(): string {
      return ($this->classes !== '') ? "class='{$this->classes}'" : "";
    }

    public function getText(): string {
      return $this->text;
    }

    public function getURL(): string {
      return $this->url;
    }

    public function getAction(): string|bool {
      return $this->action;
    }

    public function getTarget(): string {
      return $this->target;
    }


	}
