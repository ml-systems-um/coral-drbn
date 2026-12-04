<?php

	namespace resources;
  use common\NamedArguments;
  use resources\Database\User AS DatabaseUser;

	class User {
    private string $loginID = "";
    private string $firstName = "";
    private string $lastName = "";
    private string $emailAddress = "";
    private bool $isAdmin = FALSE;
    private bool $canEdit = FALSE;
    private bool $canEditAccounts = FALSE;

    public function __construct(NamedArguments $loginID){
      $user = new DatabaseUser($loginID);
      echo '<pre>';
      var_dump($user);
      echo '</pre>';

    }


	}
