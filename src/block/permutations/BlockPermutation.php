<?php
declare(strict_types=1);

namespace customiesdevs\customies\block\permutations;

use customiesdevs\customies\block\component\BlockComponent;

class BlockPermutation {

    /** @var BlockComponent[] */
    private readonly array $components;

    /**
     * @param string $condition
     * @param BlockComponent|BlockComponent[] $components
     */
    public function __construct(
        private readonly string $condition,
        BlockComponent|array $components
    ) {
        $this->components = $components instanceof BlockComponent
            ? [$components]
            : $components;

        foreach($this->components as $component){
            if(!$component instanceof BlockComponent){
                throw new \InvalidArgumentException(
                    "All components must implement " . BlockComponent::class
                );
            }
        }
    }

    public function getCondition(): string {
        return $this->condition;
    }

    /** @return BlockComponent[] */
    public function getComponents(): array {
        return $this->components;
    }

    public function toArray(): array {
        $components = [];

        foreach($this->components as $component){
            $components[$component->getName()] = $component->getValue();
        }

        return [
            "condition" => $this->condition,
            "components" => $components
        ];
    }
}