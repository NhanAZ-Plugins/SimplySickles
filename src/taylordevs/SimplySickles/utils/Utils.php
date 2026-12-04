<?php

declare(strict_types=1);

namespace taylordevs\SimplySickles\utils;

use pocketmine\block\Beetroot;
use pocketmine\block\Block;
use pocketmine\block\Carrot;
use pocketmine\block\Crops;
use pocketmine\block\Potato;
use pocketmine\block\VanillaBlocks;
use pocketmine\block\Wheat;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\world\World;
use function mt_rand;

class Utils {
	public static function autoRefill(Block $block, Vector3 $position, World $world) : void {
		if (!$block instanceof Crops) {
			return;
		}

		/** @var array{Crops, Item, int, int}|null $crop */
		$crop = match (true) {
			$block instanceof Wheat => [VanillaBlocks::WHEAT(), VanillaItems::WHEAT(), 1, 1],
			$block instanceof Potato => [VanillaBlocks::POTATOES(), VanillaItems::POTATO(), 1, 5],
			$block instanceof Carrot => [VanillaBlocks::CARROTS(), VanillaItems::CARROT(), 1, 4],
			$block instanceof Beetroot => [VanillaBlocks::BEETROOTS(), VanillaItems::BEETROOT(), 1, 1],
			default => null,
		};
		if ($crop === null) {
			return;
		}

		[$newBlock, $item, $minCount, $maxCount] = $crop;
		$world->setBlock($position, $newBlock);
		if ($block->getAge() >= Crops::MAX_AGE) {
			$count = $minCount === $maxCount ? $minCount : mt_rand($minCount, $maxCount);
			$world->dropItem(
				new Vector3($position->getX(), $position->getY(), $position->getZ()),
				$item->setCount($count)
			);
		}
	}
}
