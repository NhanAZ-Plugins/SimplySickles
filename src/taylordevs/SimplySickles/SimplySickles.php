<?php

declare(strict_types=1);

namespace taylordevs\SimplySickles;

use AxolotlBucketLabs\Customies\Customies;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDefinition;
use AxolotlBucketLabs\ResourcePackManager\ResourcePackManager;
use LogicException;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\crafting\ShapedRecipe;
use pocketmine\crafting\ShapelessRecipe;
use pocketmine\crafting\ShapelessRecipeType;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\StringToItemParser;
use pocketmine\item\VanillaItems;
use pocketmine\plugin\DisablePluginException;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;
use taylordevs\SimplySickles\item\Diamond_Sickle;
use taylordevs\SimplySickles\item\Golden_Sickle;
use taylordevs\SimplySickles\item\Iron_Sickle;
use taylordevs\SimplySickles\item\Netherite_Sickle;
use taylordevs\SimplySickles\item\Sickle;
use taylordevs\SimplySickles\listener\EventListener;

class SimplySickles extends PluginBase {
	private const ITEM_NAMESPACE = "simplysickles";
	private const RESOURCE_PACK_FOLDER = "SimplySickles";

	private const ITEM_NAMES = [
		"iron_sickle" => "Iron Sickle",
		"golden_sickle" => "Golden Sickle",
		"diamond_sickle" => "Diamond Sickle",
		"netherite_sickle" => "Netherite Sickle",
	];

	protected function onEnable() : void {
		if (!ResourcePackManager::compileAndRegister($this, self::RESOURCE_PACK_FOLDER)) {
			throw new DisablePluginException();
		}

		$customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
		if (!$customies instanceof Customies) {
			throw new PluginException("SimplySickles requires the Customies plugin");
		}

		$itemRegistry = $customies->getItems();
		/** @var array<string, Item> $items */
		$items = [];
		foreach (self::ITEM_NAMES as $name => $displayName) {
			$identifier = self::ITEM_NAMESPACE . ":" . $name;
			$itemRegistry->register(new ItemDefinition(
				identifier: $identifier,
				factory: static fn(int $typeId) : Sickle => self::createItem($name, $typeId, $displayName),
				components: static fn(Sickle $item) : ItemComponents => ItemComponents::forTool($item)
					->icon($identifier)
					->handEquipped(),
				creativeInfo: new CreativeInventoryInfo(CreativeCategory::ITEMS),
			));
			$registeredItem = $itemRegistry->get($identifier);
			$items[$name] = $registeredItem;
			StringToItemParser::getInstance()->register($name, static fn(string $input) : Item => clone $registeredItem);
		}

		$craftManager = $this->getServer()->getCraftingManager();
		foreach ([
			"iron_sickle" => VanillaItems::IRON_INGOT(),
			"golden_sickle" => VanillaItems::GOLD_INGOT(),
			"diamond_sickle" => VanillaItems::DIAMOND()
		] as $name => $item) {
			$craftManager->registerShapedRecipe(new ShapedRecipe(
				[
					' AA',
					'  A',
					'CA '
				],
				[
					'A' => new ExactRecipeIngredient($item),
					'C' => new ExactRecipeIngredient(VanillaItems::STICK())
				],
				[
					$items[$name]
				]
			));
		}
		$craftManager->registerShapelessRecipe(new ShapelessRecipe(
			[
				new ExactRecipeIngredient($items["diamond_sickle"]),
				new ExactRecipeIngredient(VanillaItems::NETHERITE_INGOT())
			],
			[
				$items["netherite_sickle"]
			],
			ShapelessRecipeType::SMITHING()
		));
		$this->getServer()->getPluginManager()->registerEvents(new EventListener(), $this);
	}

	protected function onDisable() : void {
		ResourcePackManager::unregister($this);
	}

	private static function createItem(string $name, int $typeId, string $displayName) : Sickle {
		return match ($name) {
			"iron_sickle" => new Iron_Sickle(new ItemIdentifier($typeId), $displayName),
			"golden_sickle" => new Golden_Sickle(new ItemIdentifier($typeId), $displayName),
			"diamond_sickle" => new Diamond_Sickle(new ItemIdentifier($typeId), $displayName),
			"netherite_sickle" => new Netherite_Sickle(new ItemIdentifier($typeId), $displayName),
			default => throw new LogicException("Unknown SimplySickles item: " . $name),
		};
	}
}
