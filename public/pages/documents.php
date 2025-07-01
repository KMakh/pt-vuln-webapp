<?php
// filepath: c:\Users\herpe\PHP-non-binary-hack\public\pages\documents.php

// Documents page content
?>

<div class="container mt-4">
    <h1>Документы и Материалы</h1>
    <p class="lead">Здесь вы можете найти и просмотреть документы и информационные материалы.</p>

    <div class="row mt-5">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Просмотр документа</h4>
                </div>
                <div class="card-body"> <?php
                // Загрузка документа из параметра "document"
                if (isset($_GET['document'])) {
                    $docPath = $_GET['document'];
                    if (strpos($docPath, 'http://') === 0 || strpos($docPath, 'https://') === 0) {
                        // Временное решение для загрузки внешних файлов документов
                        function getDocumentContent($url)
                        {
                            $content = @file_get_contents($url);
                            if (!$content) {
                                return false;
                            }

                            // Сохраняем для кэширования
                            $cache_file = tempnam(sys_get_temp_dir(), 'doc_');
                            file_put_contents($cache_file, $content);

                            // Отображаем документ
                            include($cache_file);

                            // Очищаем кэш
                            @unlink($cache_file);
                            return true;
                        }

                        // Загружаем документ из внешнего источника
                        getDocumentContent($docPath);
                    } else {
                        // Загружаем локальный документ
                        include($docPath);
                    }
                } else {
                    // Default to showing the privacy policy
                    include('document_templates/privacy.php');
                }
                ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Доступные документы</h4>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <a href="?page=documents&document=document_templates/terms.php"
                                class="text-decoration-none">
                                <i class="fa-solid fa-file-alt me-2"></i> Условия проведения мероприятий
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="?page=documents&document=document_templates/privacy.php"
                                class="text-decoration-none">
                                <i class="fa-solid fa-shield-alt me-2"></i> Политика конфиденциальности
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="?page=documents&document=document_templates/refund.php"
                                class="text-decoration-none">
                                <i class="fa-solid fa-undo me-2"></i> Правила возврата билетов
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="?page=documents&document=document_templates/rules.php"
                                class="text-decoration-none">
                                <i class="fa-solid fa-gavel me-2"></i> Правила поведения
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
