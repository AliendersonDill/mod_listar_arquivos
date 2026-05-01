<?php
/**
 * @package     Joomla.Module
 * @subpackage  mod_listarquivos
 * @copyright   (C) 2026 ST DILL. Todos os direitos reservados.
 * @author      ST DILL
 */

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Uri\Uri;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Module\Listarquivos\Site\Helper\ListarHelper;

/** @var array $items */
/** @var string $subDir */
/** @var string $fullPath */
/** @var int $total */
/** @var int $limit */
/** @var int $page */

$baseUri    = Uri::base();
$currentUri = clone Uri::getInstance(); // Proteção contra efeito singleton nas URLs
?>

<div class="container-bi">
    <?php // Lógica do Botão Voltar: só exibe se não estiver na raiz ?>
    <?php if ($subDir !== ''): ?>
        <p>
            <?php 
                // Remove o parâmetro 'dir' para voltar ao início ou reconstrói o caminho anterior
                $backUri = clone $currentUri;
                $backUri->delVar('dir')->delVar('page');
            ?>
            <a class="back-bi" href="<?php echo htmlspecialchars($backUri->toString()); ?>">
                <img src="<?php echo $baseUri; ?>modules/mod_listarquivos/assets/images/back.png" alt="Voltar"> 
                Voltar ao Início
            </a>
        </p>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <p class="msg-bi">Não foram encontrados arquivos!</p>
    <?php else: ?>
        <ul class="listdir-bi">
            <?php foreach ($items as $item): 
                // 1. Proteção XSS: Escapa o nome do arquivo para exibição segura
                $itemEscaped = htmlspecialchars($item, ENT_QUOTES, 'UTF-8');
                $itemPath    = $fullPath . DIRECTORY_SEPARATOR . $item;
                $isFolder    = is_dir($itemPath);
                
                // 2. Lógica de Arquivos Pendentes
                $isPendente  = str_starts_with($item, '_pendente_');
                $displayName = $isPendente ? str_replace('_pendente_', '', $itemEscaped) : $itemEscaped;

                if ($isFolder) {
                    // Links para pastas: Acumula o diretório e reseta a página
                    $folderUri = clone $currentUri;
                    $link = $folderUri->setVar('dir', trim($subDir . '/' . $item, '/'))
                                      ->delVar('page')
                                      ->toString();
                    $icon = 'directory.png';
                } else {
                    // Links para arquivos: Caminho direto para a pasta images
                    $link = $baseUri . 'images/' . ($subDir ? htmlspecialchars($subDir) . '/' : '') . $itemEscaped;
                    
                    // 3. Lógica de Ícone por Extensão
                    $ext  = strtolower(pathinfo($item, PATHINFO_EXTENSION)) ?: 'file';
                    $icon = $isPendente ? 'pending.png' : $ext . '.png';
                    
                    // Cálculo do tamanho via Helper (ignora se for pendente)[cite: 4, 10]
                    $fileSize = $isPendente ? 'Indisponível' : ListarHelper::formatBytes((int)@filesize($itemPath));
                }
            ?>
                <li class="<?php echo $isPendente ? 'li-pendente' : ''; ?>">
                    <?php if ($isPendente): ?>
                        <div class="item-pendente">
                            <img src="<?php echo $baseUri; ?>modules/mod_listarquivos/assets/images/<?php echo $icon; ?>" alt="Pendente">
                            <span class="item-name"><?php echo HTMLHelper::_('string.truncate', $displayName, 60); ?></span>
                            <span class="badge-pendente">[ Aguardando ]</span>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo htmlspecialchars($link); ?>" <?php echo !$isFolder ? 'target="_blank"' : ''; ?>>
                            <img src="<?php echo $baseUri; ?>modules/mod_listarquivos/assets/images/<?php echo $icon; ?>" 
                                 onerror="this.src='<?php echo $baseUri; ?>modules/mod_listarquivos/assets/images/file.png'">
                            <span class="item-name"><?php echo HTMLHelper::_('string.truncate', $itemEscaped, 60); ?></span>
                            <?php if (!$isFolder): ?>
                                <span class="item-size">(<?php echo $fileSize; ?>)</span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php // 4. Lógica de Paginação ?>
        <?php if ($total > $limit): ?>
            <div class="pagination-bi">
                <?php 
                    $totalPages = (int) ceil($total / $limit);
                ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php $pageUri = clone $currentUri; ?>
                    <a href="<?php echo htmlspecialchars($pageUri->setVar('page', $i)->toString()); ?>" 
                       class="page-link <?php echo ($i === (int)$page) ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>