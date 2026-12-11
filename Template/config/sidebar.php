<li <?= $this->app->checkMenuSelection('UpdaterController', '', 'ModMenuUpdater') ?>>
    <?= $this->url->link(t('ModMenu Updater'), 'UpdaterController', 'show', ['plugin' => 'ModMenuUpdater']) ?>
</li>
