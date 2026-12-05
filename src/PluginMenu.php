<?php
namespace ProjectSoft;

class PluginMenu
{
	private $modx;
	
	private $event;
	
	private $params;
	
	public function __construct(\DocumentParser $modx)
	{
		$this->modx = $modx;
		$this->event = $this->modx->event;
		$this->params = $this->event->params;
		$name = $this->event->name;
		//file_put_contents(__DIR__ . "/result.txt", print_r($name, true), FILE_APPEND);
	}
}