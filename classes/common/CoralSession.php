<?php
namespace common;
class CoralSession {
  private static bool $opened;

  public static function get(string $key){
    self::open_for_read();
    return ($_SESSION[$key]) ?? NULL;
  }

  public static function set(string $key, $value): void {
    session_start();
    $_SESSION[$key] = $value;
    session_write_close();
    self::$opened = TRUE;
  }
  private static function open_for_read(): void {
    if (!isset(self::$opened)) {
       session_start();
       session_write_close();
       self::$opened = true;
     }
  }
}

?>
