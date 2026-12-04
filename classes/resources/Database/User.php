<?php

	namespace resources\Database;
  use common\DatabaseObject;

	class User extends DatabaseObject {
    protected function defineRelationships() {}

    protected function overridePrimaryKeyName() {
      $this->primaryKeyName = 'loginID';
    }


	}
