<?php
/**
 * @package     Joomla.Module
 * @subpackage  mod_listarquivos
 * @copyright   (C) 2026 ST DILL. Todos os direitos reservados.
 * @author      ST DILL
 */

declare(strict_types=1);

namespace Joomla\Module\Listarquivos\Site\Helper;[cite: 7, 10]

defined('_JEXEC') or die;

use Joomla\CMS\Filesystem\Folder;

/**
 * Classe Helper para o módulo Listar Arquivos.
 * 
 * Segue o padrão de métodos estáticos conforme o tutorial oficial do Joomla 5.[cite: 10]
 */
class ListarHelper
{
    /**
     * Extensões proibidas por segurança (Anti-exposição).
     * @var array
     */
    private static array $blockedExtensions = [
        'php', 'phtml', 'phar', 'js', 'sh', 'exe', 'env', 'htaccess', 
        'sql', 'ini', 'log', 'json', 'xml'
    ];[cite: 5]

    /**
     * Obtém pastas e arquivos de forma segura.
     * 
     * @param   string  $path  Caminho absoluto no servidor.
     * @return  array  Lista consolidada de itens.
     */
    public static function getItems(string $path): array
    {
        if (!is_dir($path)) {
            return [];
        }

        // Utiliza a API do Joomla para listar diretórios e arquivos
        $folders  = Folder::folders($path) ?: [];
        $allFiles = Folder::files($path, '.', false, false, ['index.php', '.htaccess']) ?: [];
        
        $filteredFiles = array_filter($allFiles, function($file) {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            return !in_array($ext, self::$blockedExtensions);
        });
        

        // Retorna pastas primeiro, depois arquivos
        return array_merge($folders, array_values($filteredFiles));
    }

    /**
     * Converte bytes em formato humano (KB, MB, etc).
     * 
     * @param   int  $bytes      Tamanho em bytes.
     * @param   int  $precision  Casas decimais.
     * @return  string
     */
    public static function formatBytes(int $bytes, int $precision = 2): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $pow   = min((int)floor(log($bytes, 1024)), count($units) - 1);
        
        return round($bytes / (1024 ** $pow), $precision) . ' ' . $units[$pow];
    }
    
}