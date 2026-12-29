
<h1 class="text-3xl font-bold">Les tâches</h1>
<?php
$resume = [
    'faire' => 0,
    'en cours' => 0,
    'termine' => 0
];

foreach ($lignes as $ligne) {
    $etat = strtolower(trim($ligne['etat']));

    if (isset($resume[$etat])) {
        $resume[$etat]++;
    }
}
?>

<div class="my-6 grid grid-cols-3 gap-3">
    <?php foreach (ETATS as $nom): ?>
        <p class="rounded-xl bg-teal-50 p-4">
            <strong class="block text-4xl">
                <?= $resume[$nom] ?? 0 ?>
            </strong>
            <?= e($nom) ?>
        </p>
    <?php endforeach; ?>
</div>



<table class="w-full text-left">
    <tr class="border-b-2 border-stone-900">
        <th class="py-3">Titre</th>
        <th>Date limite</th>
        <th>État</th>
        <th>Projet</th>
        <th></th>
    </tr>

    <?php foreach ($lignes as $ligne): ?>
        <tr class="border-b border-stone-200">
            <td class="py-3 font-semibold">
                <?= e($ligne['titre']) ?>
            </td>
            <td><?= e($ligne['date_limite']) ?></td>
            <td><?= e($ligne['etat']) ?></td>
            <td><?= e($ligne['projet']) ?></td>
            <td class="text-right">
                <!-- Les actions arrivent ici -->
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<p class="mt-4 text-stone-600">
    <?= count($lignes) ?> ligne(s)
</p>
