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
                $inputToGameKeyMapping = (new \org\allbinary\game\input\mapping\InputToGameKeyMapping())->jinit_InputToGameKeyMapping_0();
                $gameKeyFactory = \org\allbinary\game\input\GameKeyFactory::getInstance_0();
                $inputToGameKeyMapping->add_2($gameKeyFactory->UP, $gameKeyFactory->UP);
                $inputToGameKeyMapping->add_2($gameKeyFactory->DOWN, $gameKeyFactory->DOWN);
                $inputToGameKeyMapping->add_2($gameKeyFactory->LEFT, $gameKeyFactory->LEFT);
                $inputToGameKeyMapping->add_2($gameKeyFactory->RIGHT, $gameKeyFactory->RIGHT);
                $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM1, $gameKeyFactory->GAME_A);
                $this->inputToGameKeyMapping = $inputToGameKeyMapping;
            }
        } catch (\Throwable $jxN68768) {
            $jcN68768 = \JR::caught($jxN68768);
            if (($jcN68768 instanceof \java\lang\Exception)) {
                $e = $jcN68768;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            } else {
                throw $jxN68768;
            }
        }
        return $this->inputToGameKeyMapping;
    }
}

\org\allbinary\game\input\PlatformFormInputMappingFactory::jclinit();

