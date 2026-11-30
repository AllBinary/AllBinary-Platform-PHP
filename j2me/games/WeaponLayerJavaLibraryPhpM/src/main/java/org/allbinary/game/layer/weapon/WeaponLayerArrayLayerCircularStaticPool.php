<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\weapon;

class WeaponLayerArrayLayerCircularStaticPool extends \java\lang\Object_ {
    public $MAX = 0;
    public $circularIndexUtil = null;
    public $WEAPONLAYER_ARRAY = null;
    public $TWO_WEAPONLAYER_ARRAY = null;
    public $THREE_WEAPONLAYER_ARRAY = null;
    public static $jci_WeaponLayerArrayLayerCircularStaticPool = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_WeaponLayerArrayLayerCircularStaticPool) {
            return;
        }
        self::$jci_WeaponLayerArrayLayerCircularStaticPool = true;
        self::$instance = (new \org\allbinary\game\layer\weapon\WeaponLayerArrayLayerCircularStaticPool())->jinit_WeaponLayerArrayLayerCircularStaticPool_0();
    }

    public function initFields_WeaponLayerArrayLayerCircularStaticPool() {
        $this->MAX = 5;
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1($this->MAX);
        $this->WEAPONLAYER_ARRAY = \JR::newArray(\JR::i32($this->MAX * 2), null);
        $this->TWO_WEAPONLAYER_ARRAY = \JR::newArray($this->MAX, null);
        $this->THREE_WEAPONLAYER_ARRAY = \JR::newArray($this->MAX, null);
        return $this;
    }

    public function jinit_WeaponLayerArrayLayerCircularStaticPool_0() {
        $this->jinit_Object_0();
        $this->initFields_WeaponLayerArrayLayerCircularStaticPool();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function init_0() {
        $index = 0;
        for (; ($index < $this->MAX); $index = \JR::i32($index + 1)) {
            $this->WEAPONLAYER_ARRAY[$index] = \JR::newArray(1, null);
            $this->TWO_WEAPONLAYER_ARRAY[$index] = \JR::newArray(2, null);
            $this->THREE_WEAPONLAYER_ARRAY[$index] = \JR::newArray(3, null);
        }
        $this->WEAPONLAYER_ARRAY = $this->WEAPONLAYER_ARRAY;
        $this->TWO_WEAPONLAYER_ARRAY = $this->TWO_WEAPONLAYER_ARRAY;
        $this->THREE_WEAPONLAYER_ARRAY = $this->THREE_WEAPONLAYER_ARRAY;
    }
    public function getWeaponLayerArrays_1($size) {
        if (($size == 1)) {
            return $this->WEAPONLAYER_ARRAY;
        } else if (($size == 2)) {
            return $this->TWO_WEAPONLAYER_ARRAY;
        } else if (($size == 3)) {
            return $this->THREE_WEAPONLAYER_ARRAY;
        }
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getInstanceArray_1($size) {
        $weaponLayerArray = $this->getWeaponLayerArrays_1($size)[$this->circularIndexUtil->getIndex_0()];
        $this->circularIndexUtil->next_0();
        return $weaponLayerArray;
    }
}

\org\allbinary\game\layer\weapon\WeaponLayerArrayLayerCircularStaticPool::jclinit();

