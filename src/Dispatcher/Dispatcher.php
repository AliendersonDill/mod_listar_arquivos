<?php
namespace Joomla\Module\Listarquivos\Site\Dispatcher;

defined('_JEXEC') or die;

use Joomla\CMS\Dispatcher\DispatcherInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ModuleHelper;
use Joomla\Module\Listarquivos\Site\Helper\ListarHelper;

class Dispatcher implements DispatcherInterface
{
    public function dispatch()
    {
        $app    = Factory::getApplication();
        $params = $this->module->params; // Parâmetros do módulo injetados automaticamente
        $input  = $app->getInput();
        
        // Ativos
        $wa = $app->getDocument()->getWebAssetManager();
        $wa->registerStyle('mod_listarquivos.main', 'modules/mod_listarquivos/assets/css/style.css');
        $wa->useStyle('mod_listarquivos.main');

        // Lógica de Caminhos (Segurança)
        $rootPath = JPATH_SITE . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . $params->get('base_path', 'arquivos');
        $realRoot = realpath($rootPath) ?: JPATH_SITE . DIRECTORY_SEPARATOR . 'images';
        $fullPath = realpath($realRoot . DIRECTORY_SEPARATOR . $input->get('dir', '', 'path'));

        if (!$fullPath || !str_starts_with($fullPath, $realRoot)) {
            $fullPath = $realRoot;
        }

        // Obtém itens via Helper estático (conforme tutorial)
        $items = ListarHelper::getItems($fullPath);
        
        // Paginação
        $total = count($items);
        $limit = max(1, (int) $params->get('limit', 20));
        $page  = max(1, $input->getInt('page', 1));
        $items = array_slice($items, ($page - 1) * $limit, $limit);

        // Renderiza o layout
        require ModuleHelper::getLayoutPath('mod_listarquivos', $params->get('layout', 'default'));
    }
}