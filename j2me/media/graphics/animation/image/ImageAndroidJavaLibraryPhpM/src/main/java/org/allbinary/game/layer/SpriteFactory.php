<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class SpriteFactory extends \java\lang\Object_ implements \org\allbinary\game\layer\SpriteFactoryInterface {
    public $logUtil = null;
    public static $jci_SpriteFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SpriteFactory) {
            return;
        }
        self::$jci_SpriteFactory = true;
        self::$instance = (new \org\allbinary\game\layer\SpriteFactory())->jinit_SpriteFactory_0();
    }

    public function initFields_SpriteFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_SpriteFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SpriteFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function createSprite_3($image, $frameWidth, $frameHeight) {
        return (new \javax\microedition\lcdui\game\Sprite())->jinit_Sprite_5($image, $frameWidth, $frameHeight, \JR::idiv($image->getWidth_0(), $frameWidth), \JR::idiv($image->getHeight_0(), $frameHeight));
    }
}

\org\allbinary\game\layer\SpriteFactory::jclinit();

