<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\hud\basic;

class NumberStringHudFactory extends \java\lang\Object_ {
    public $NULL_NUMBER_STRING_HUD = null;
    public static $jci_NumberStringHudFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NumberStringHudFactory) {
            return;
        }
        self::$jci_NumberStringHudFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0();
    }

    public function initFields_NumberStringHudFactory() {
        $this->NULL_NUMBER_STRING_HUD = $this->createHud_0();
        return $this;
    }

    public function jinit_NumberStringHudFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_NumberStringHudFactory();
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()))) {
            self::$instance = (new \org\allbinary\game\ag\layer\hud\basic\NumberStringHudFactory())->jinit_NumberStringHudFactory_0();
        }
        return self::$instance;
    }
    public function createHud_0() {
        try {
            return (new \org\allbinary\game\ag\layer\hud\basic\NumberStringHud())->jinit_NumberStringHud_6(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, 9, \org\allbinary\game\graphics\hud\BasicHudFactory::getInstance_0()->ABSOLUTE, 1, 0, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->NULL_COLOR);
        } catch (\Throwable $jxN69434) {
            $jcN69434 = \JR::caught($jxN69434);
            if (($jcN69434 instanceof \java\lang\Exception)) {
                $e = $jcN69434;
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->CONSTRUCTOR, $e);
            throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
            } else {
                throw $jxN69434;
            }
        }
    }
}

\org\allbinary\game\ag\layer\hud\basic\NumberStringHudFactory::jclinit();

