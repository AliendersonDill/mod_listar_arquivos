<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_listarquivos
 * @copyright   (C) 2026 ST DILL
 */

defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;

// O Joomla busca o Dispatcher registrado no Provider e executa o método dispatch()[cite: 6, 9]
$dispatcher = ModuleHelper::getDispatcher($module, $app);
$dispatcher->dispatch();