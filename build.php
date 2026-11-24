<?php
$pharName = 'Customies.phar';
$pharPath = 'Customies.phar';

if (file_exists($pharPath)) {	// Удаляем старый phar-файл если существует
    unlink($pharPath);
    echo "✓ Удален старый phar-файл\n";
}

$phar = new Phar($pharPath);	// Создаем новый phar
$phar->setStub('<?php __HALT_COMPILER(); ?>');

// Список основных файлов для добавления
$filesToAdd = [
    'plugin.yml',
    'src/Customies.php',
    'src/CustomiesListener.php',
    'src/block/BlockPalette.php',
    'src/block/CustomiesBlockFactory.php',
    'src/block/component/BlockComponent.php',
    'src/block/component/BlockComponents.php',
    'src/block/component/BlockComponentsTrait.php',
    'src/block/component/BlockTagsComponent.php',
    'src/block/component/ChestObstructionComponent.php',
    'src/block/component/CollisionBoxComponent.php',
    'src/block/component/ConnectionRuleComponent.php',
    'src/block/component/DestructibleByExplosionComponent.php',
    'src/block/component/DestructibleByMiningComponent.php',
    'src/block/component/DestructionParticlesComponent.php',
    'src/block/component/DisplayNameComponent.php',
    'src/block/component/EmbeddedVisualComponent.php',
    'src/block/component/FlammableComponent.php',
    'src/block/component/FlowerPottableComponent.php',
    'src/block/component/FrictionComponent.php',
    'src/block/component/GeometryComponent.php',
    'src/block/component/ItemVisualComponent.php',
    'src/block/component/LeashableComponent.php',
    'src/block/component/LightDampeningComponent.php',
    'src/block/component/LightEmissionComponent.php',
    'src/block/component/LiquidDetectionComponent.php',
    'src/block/component/MapColorComponent.php',
    'src/block/component/MaterialInstancesComponent.php',
    'src/block/component/PlacementFilterComponent.php',
    'src/block/component/RandomOffsetComponent.php',
    'src/block/component/SelectionBoxComponent.php',
    'src/block/component/SupportComponent.php',
    'src/block/component/TransformationComponent.php',
    'src/block/permutations/BlockPermutation.php',
    'src/block/permutations/BlockPermutations.php',
    'src/block/permutations/BlockPermutationsTrait.php',
    'src/block/permutations/Permutations.php',
    'src/block/permutations/traits/BlockFaceRotationTrait.php',
    'src/block/permutations/traits/CardinalDirectionRotationTrait.php',
    'src/block/permutations/traits/FacingDirectionRotationTrait.php',
    'src/block/permutations/traits/LogRotationTrait.php',
    'src/block/properties/AllowedFace.php',
    'src/block/properties/BlockDescriptor.php',
    'src/block/properties/Box.php',
    'src/block/properties/CullingShape.php',
    'src/block/properties/Material.php',
    'src/block/properties/PlacementCondition.php',
    'src/block/properties/RenderMethod.php',
    'src/block/properties/TintMethod.php',
    'src/block/states/BlockState.php',
    'src/block/states/BlockStates.php',
    'src/block/states/BlockStatesTrait.php',
    'src/entity/CustomiesEntityFactory.php',
    'src/item/CreativeInventoryInfo.php',
    'src/item/CustomiesItemFactory.php',
    'src/item/ItemComponents.php',
    'src/item/ItemComponentsTrait.php',
    'src/item/component/AllowOffHandComponent.php',
    'src/item/component/BundleInteractionComponent.php',
    'src/item/component/CanDestroyInCreativeComponent.php',
    'src/item/component/CompostableComponent.php',
    'src/item/component/CooldownComponent.php',
    'src/item/component/DamageAbsorptionComponent.php',
    'src/item/component/DamageComponent.php',
    'src/item/component/DiggerComponent.php',
    'src/item/component/DisplayNameComponent.php',
    'src/item/component/DurabilityComponent.php',
    'src/item/component/DurabilitySensorComponent.php',
    'src/item/component/DyeableComponent.php',
    'src/item/component/EnchantableComponent.php',
    'src/item/component/FireResistantComponent.php',
    'src/item/component/FoodComponent.php',
    'src/item/component/FuelComponent.php',
    'src/item/component/GlintComponent.php',
    'src/item/component/HandEquippedComponent.php',
    'src/item/component/HoverTextColorComponent.php',
    'src/item/component/IconComponent.php',
    'src/item/component/InteractButtonComponent.php',
    'src/item/component/ItemComponent.php',
    'src/item/component/ItemTagsComponent.php',
    'src/item/component/KineticWeaponComponent.php',
    'src/item/component/LiquidClippedComponent.php',
    'src/item/component/MaxStackSizeComponent.php',
    'src/item/component/PiercingWeaponComponent.php',
    'src/item/component/ProjectileComponent.php',
    'src/item/component/RarityComponent.php',
    'src/item/component/RecordComponent.php',
    'src/item/component/RepairableComponent.php',
    'src/item/component/ShooterComponent.php',
    'src/item/component/ShouldDespawnComponent.php',
    'src/item/component/StackedByDataComponent.php',
    'src/item/component/StorageItemComponent.php',
    'src/item/component/StorageWeightLimitComponent.php',
    'src/item/component/StorageWeightModifierComponent.php',
    'src/item/component/SwingDurationComponent.php',
    'src/item/component/SwingSoundsComponent.php',
    'src/item/component/ThrowableComponent.php',
    'src/item/component/UseAnimationComponent.php',
    'src/item/component/UseModifiersComponent.php',
    'src/item/component/WearableComponent.php',
    'src/item/properties/DamageCause.php',
    'src/item/properties/EffectType.php',
    'src/item/properties/ParticleType.php',
    'src/item/properties/RepairAmount.php',
    'src/item/properties/RepairItems.php',
    'src/item/properties/SoundEvent.php',
    'src/task/AsyncRegisterBlocksTask.php',
    'src/util/NBT.php',
];

// 1. Проверяем и добавляем основные файлы
echo "\n--- Основные файлы ---\n";
foreach($filesToAdd as $file) {
    if(file_exists($file)) {
        $phar->addFile($file);
        $added[] = $file;
        echo "✓ Добавлен: $file\n";
    } else {
        $missing[] = $file;
        echo "✗ ПРОПУЩЕН: $file (файл не найден)\n";
    }
}

// Устанавливаем stub
$phar->setStub(
    "<?php
    require_once('phar://' . __FILE__ . '/src/Customies.php');
    __HALT_COMPILER();
    ?>"
);

$phar->stopBuffering();

echo "\n✅ Phar архив создан: $pharName\n";
echo "Размер: " . round(filesize($pharPath) / 1024, 2) . " KB\n";