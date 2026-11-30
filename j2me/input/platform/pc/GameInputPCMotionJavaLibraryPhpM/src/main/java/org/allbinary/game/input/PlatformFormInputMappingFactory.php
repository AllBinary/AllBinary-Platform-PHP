<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class PlatformFormInputMappingFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $inputToGameKeyMapping = null;
    public static $jci_PlatformFormInputMappingFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PlatformFormInputMappingFactory) {
            return;
        }
        self::$jci_PlatformFormInputMappingFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_PlatformFormInputMappingFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->inputToGameKeyMapping = \org\allbinary\game\input\mapping\InputToGameKeyMapping::getNullInstance_0();
        return $this;
    }

    public function jinit_PlatformFormInputMappingFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PlatformFormInputMappingFactory();
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\input\PlatformFormInputMappingFactory())->jinit_PlatformFormInputMappingFactory_0();
        }
        return self::$instance;
    }
    public function getOrCreate_0() {
        try {
            if ((\JR::same($this->inputToGameKeyMapping, \org\allbinary\game\input\mapping\InputToGameKeyMapping::getNullInstance_0()))) {
                $pcKeyFactory = \org\allbinary\game\input\PCKeyFactory::getInstance_0();
                $inputToGameKeyMapping = (new \org\allbinary\game\input\mapping\InputToGameKeyMapping())->jinit_InputToGameKeyMapping_0();
                $gameKeyFactory = \org\allbinary\game\input\GameKeyFactory::getInstance_0();
                $basicTouchInputFactory = \org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0();
                $inputToGameKeyMapping->add_2($gameKeyFactory->UP, $pcKeyFactory->DPAD_UP);
                $inputToGameKeyMapping->add_2($gameKeyFactory->DOWN, $pcKeyFactory->DPAD_DOWN);
                $inputToGameKeyMapping->add_2($gameKeyFactory->LEFT, $pcKeyFactory->DPAD_LEFT);
                $inputToGameKeyMapping->add_2($gameKeyFactory->RIGHT, $pcKeyFactory->DPAD_RIGHT);
                $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM1, $pcKeyFactory->ENTER);
                $inputToGameKeyMapping->add_2($gameKeyFactory->UP, $basicTouchInputFactory->UP);
                $inputToGameKeyMapping->add_2($gameKeyFactory->LEFT, $basicTouchInputFactory->LEFT);
                $inputToGameKeyMapping->add_2($gameKeyFactory->RIGHT, $basicTouchInputFactory->RIGHT);
                $inputToGameKeyMapping->add_2($gameKeyFactory->DOWN, $basicTouchInputFactory->DOWN);
                $this->inputToGameKeyMapping = $inputToGameKeyMapping;
            }
        } catch (\Throwable $jxN70457) {
            $jcN70457 = \JR::caught($jxN70457);
            if (($jcN70457 instanceof \java\lang\Exception)) {
                $e = $jcN70457;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            } else {
                throw $jxN70457;
            }
        }
        return $this->inputToGameKeyMapping;
    }
}

\org\allbinary\game\input\PlatformFormInputMappingFactory::jclinit();

