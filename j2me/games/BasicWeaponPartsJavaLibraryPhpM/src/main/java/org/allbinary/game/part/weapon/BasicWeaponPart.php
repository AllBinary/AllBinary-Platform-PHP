<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\part\weapon;

class BasicWeaponPart extends \java\lang\Object_ implements \org\allbinary\game\part\PartInterface, \org\allbinary\game\part\weapon\SalvoInterface {
    public $animationInterface = null;
    public $ownerLayerInterface = null;
    public $weaponProperties = null;
    public $scoreableInterface = null;
    public $relativeRelationship = null;
    public static $jci_BasicWeaponPart = false;
    public static $NULL_BASIC_WEAPON_PART = null;

    public static function jclinit() {
        if (self::$jci_BasicWeaponPart) {
            return;
        }
        self::$jci_BasicWeaponPart = true;
        self::$NULL_BASIC_WEAPON_PART = \org\allbinary\game\part\weapon\BasicWeaponPart::createBasicWeaponPart_1(\org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0));
    }

    public function initFields_BasicWeaponPart() {
        $this->animationInterface = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        $this->ownerLayerInterface = \org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER;
        $this->weaponProperties = \org\allbinary\game\combat\weapon\WeaponProperties::$NULL_WEAPON_PROPERTIES;
        $this->scoreableInterface = \org\allbinary\game\score\NoScoreable::getInstance_0();
        $this->relativeRelationship = \org\allbinary\graphics\RelativeRelationship::$NULL_RELATIVE_RELATIONSHIP;
        return $this;
    }
    public static function createBasicWeaponPart_1($animationInterface) {
        return (new \org\allbinary\game\part\weapon\BasicWeaponPart())->jinit_BasicWeaponPart_5($animationInterface, \org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER, \org\allbinary\game\combat\weapon\WeaponProperties::$NULL_WEAPON_PROPERTIES, \org\allbinary\game\score\NoScoreable::getInstance_0(), \org\allbinary\graphics\RelativeRelationship::$NULL_RELATIVE_RELATIONSHIP);
    }
    public function jinit_BasicWeaponPart_5($animationInterface, $sourceLayerInterface, $weaponProperties, $scoreableInterface, $relativeRelationship) {
        $this->jinit_Object_0();
        $this->initFields_BasicWeaponPart();
        $this->init_4($sourceLayerInterface, $weaponProperties, $scoreableInterface, $relativeRelationship);
        $this->setAnimationInterface_1($animationInterface);
        return $this;
    }
    public function init_4($sourceLayerInterface, $weaponProperties, $scoreableInterface, $relativeRelationship) {
        $this->setOwnerLayerInterface_1($sourceLayerInterface);
        $this->setWeaponProperties_1($weaponProperties);
        $this->scoreableInterface = $scoreableInterface;
        $this->relativeRelationship = $relativeRelationship;
    }
    public function process_3($allbinaryLayerManager, $angle, $otherAngle) {
        $this->processScore_5($allbinaryLayerManager, $angle, $otherAngle, $this->getWeaponProperties_0(), $this->scoreableInterface);
    }
    public function processScore_5($allbinaryLayerManager, $angle, $otherAngle, $weaponProperties, $scoreableInterface) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(\org\allbinary\string\CommonStrings::getInstance_0()->NOT_IMPLEMENTED));
    }
    public function getOwnerLayerInterface_0() {
        return $this->ownerLayerInterface;
    }
    public function setOwnerLayerInterface_1($ownerLayerInterface) {
        $this->ownerLayerInterface = $ownerLayerInterface;
    }
    public function getAnimationInterface_0() {
        return $this->animationInterface;
    }
    public function setAnimationInterface_1($animationInterface) {
        $this->animationInterface = $animationInterface;
    }
    public function paint_1($graphics) {
        $viewPosition = $this->getOwnerLayerInterface_0()->getViewPosition_0();
        $viewX = $viewPosition->getX_0();
        $viewY = $viewPosition->getY_0();
        $this->animationInterface->paintXY_3($graphics, $viewX, $viewY);
    }
    public function paintThreed_1($graphics) {
    }
    public function getWeaponProperties_0() {
        return $this->weaponProperties;
    }
    public function setWeaponProperties_1($weaponProperties) {
        $this->weaponProperties = $weaponProperties;
    }
}

\org\allbinary\game\part\weapon\BasicWeaponPart::jclinit();

