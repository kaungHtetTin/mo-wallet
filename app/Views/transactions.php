<div class="page-heading"><div><span class="eyebrow"><?= e(t('THE EVERYDAY LEDGER')) ?></span><h1><?= e(t('Transactions')) ?></h1><p><?= e(t('Every income, expense, and transfer in one place.')) ?></p></div><div class="heading-actions"><a class="button" href="<?= e(page_link('export',['page'=>null])) ?>"><?= icon('download') ?><?= e(t('Export CSV')) ?></a><a class="button primary" href="<?= url('transactions/new') . '?return=' . urlencode(current_route()) ?>"><?= icon('plus') ?><?= e(t('New transaction')) ?></a></div></div>
<section class="panel ledger-panel">
    <?php $search = true; require BASE_PATH . '/app/Views/partials/filters.php'; ?>
    <div class="list-summary transaction-summary">
        <span><?= $listing['total'] ?> <?= e(t('records')) ?></span>
        <dl class="transaction-totals">
            <?php foreach (['income' => 'Income', 'expense' => 'Expense', 'transfer' => 'Transfer'] as $kind => $label): ?>
                <div><dt><?= e(t($label)) ?></dt><dd class="<?= $kind === 'income' ? 'positive' : ($kind === 'expense' ? 'negative' : '') ?>"><?= e(money($listing['totals'][$kind])) ?></dd></div>
            <?php endforeach ?>
        </dl>
    </div>
    <?php $rows=$listing['rows']; require BASE_PATH . '/app/Views/partials/ledger.php'; ?>
    <?php extract(array_intersect_key($listing,array_flip(['page','pages']))); require BASE_PATH . '/app/Views/partials/pagination.php'; ?>
</section>
