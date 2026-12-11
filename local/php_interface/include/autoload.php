<?php
namespace Rest;

class Autoloader
{

	private static $loader;
	private $classMap;

	public static function getLoader()
	{
		if (static::$loader === NULL) {
			static::$loader = new static;
		}
		return static::$loader;
	}

	public function addClassMap(array $setClassMap)
	{
		if ($this->classMap) {
			$this->classMap = array_merge($this->classMap, $setClassMap);
		} else {
			$this->classMap = $setClassMap;
		}
		return $this;
	}

	private function __construct()
	{
		$this->register();
	}

	private function register()
	{
		spl_autoload_register(array($this, 'autoload'), true, true);
	}

	private function autoload($className)
	{
		$this->checkClassMapp()->getClass($className);
	}

	private function getClass($className)
	{
		$arrPathClass = explode('\\', $className);
		$baseSpace = & $arrPathClass[0];
		if (array_key_exists($baseSpace, $this->classMap)) {
			$classPath = $this->classMap[$baseSpace] . '/' . implode('/', $arrPathClass) . '.php';
		}
		if ($classPath && is_file($classPath)) {
			require_once $classPath;
		}
	}

	private function checkClassMapp()
	{
		if (empty($this->classMap)) {
			die('Ошибка: не загружена карта классов!');
		}
		return $this;
	}

	private function __clone()
	{
		return FALSE;
	}

	private function __sleep()
	{
		return FALSE;
	}

	private function __wakeup()
	{
		return FALSE;
	}

	private static function __set_state($array)
	{
		return FALSE;
	}

}