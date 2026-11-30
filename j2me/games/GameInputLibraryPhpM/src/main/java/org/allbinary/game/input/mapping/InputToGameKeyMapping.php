<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\mapping;

class InputToGameKeyMapping extends \org\allbinary\game\input\mapping\InputMapping {
    public $gameKeyFactory = null;
    public $mappedGameKeys = null;
    public $platformToGameKeyMapping = null;
    public $negativePlatformToGameKeyMapping = null;
    public static $jci_InputToGameKeyMapping = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InputToGameKeyMapping) {
            return;
        }
        self::$jci_InputToGameKeyMapping = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_InputToGameKeyMapping() {
        $this->gameKeyFactory = \org\allbinary\game\input\GameKeyFactory::getInstance_0();
        $this->mappedGameKeys = \JR::arr([$this->gameKeyFactory->UP, $this->gameKeyFactory->DOWN, $this->gameKeyFactory->LEFT, $this->gameKeyFactory->RIGHT]);
        $this->platformToGameKeyMapping = \JR::newArray(\org\allbinary\game\input\InputFactory::getInstance_0()->MAX, null);
        $this->negativePlatformToGameKeyMapping = \JR::newArray(0, null);
        return $this;
    }
    public static function getNullInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\input\mapping\InputToGameKeyMapping())->jinit_InputToGameKeyMapping_0();
        }
        return self::$instance;
    }
    public function jinit_InputToGameKeyMapping_0() {
        $this->jinit_InputMapping_0();
        $this->initFields_InputToGameKeyMapping();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->clear_0();
        return $this;
    }
    public function clear_0() {
        $index = \JR::i32(\count($this->platformToGameKeyMapping) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $this->platformToGameKeyMapping[$index] = $this->gameKeyFactory->NONE;
        }
    }
    public function removeAll_0() {
        parent::removeAll_0();
        $this->clear_0();
    }
    public function addMapping_1($inputToGameKeyMapping) {
        $index = \JR::i32($inputToGameKeyMapping->getMaxMappable_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $input = $inputToGameKeyMapping->getInstance_1($index);
            if ((!\JR::same($input, $this->gameKeyFactory->NONE))) {
                $this->addAll_2($input, $inputToGameKeyMapping->getMappedInput_1($input));
            }
        }
    }
    public function addAll_2($input, $list) {
        $index = \JR::i32($list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $mappedToInput = $list->objectArray[$index];
            $this->add_2($input, $mappedToInput);
        }
    }
    public function add_2($input, $mappedToInput) {
        parent::add_2($input, $mappedToInput);
        $this->set_2($input, $mappedToInput);
    }
    public function remove_2($input, $mappedToInput) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($input))->append_1(' == ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($mappedToInput))->toString_0(), $this, 'InputToGameKeyMapping::remove');
        parent::remove_2($input, $mappedToInput);
        $this->set_2($input, $this->gameKeyFactory->NONE);
    }
    public function set_2($input, $mappedToInput) {
        $id = $mappedToInput->getId_0();
        if ((($id >= 0) && ($id < \count($this->platformToGameKeyMapping)))) {
            $this->platformToGameKeyMapping[$id] = $input;
        }
    }
    public function getMaxMappable_0() {
        return \count($this->platformToGameKeyMapping);
    }
    public function getReverseInstance_1($id) {
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $inputFactory = \org\allbinary\game\input\InputFactory::getInstance_0();
        $index = 0;
        for (; ($index < \count($this->platformToGameKeyMapping)); $index = \JR::i32($index + 1)) {
            if (($this->platformToGameKeyMapping[$index]->getId_0() == $id)) {
                $input = $inputFactory->getInstanceById_1($index);
                if (($input !== null)) {
                    $list->add_1($input);
                }
            }
        }
        return $list;
    }
    public function initGameKey_2($canvas, $gameKey) {
        $key = $canvas->getKeyCode_1($gameKey->getId_0());
        if ((($key < 0) && (\JR::i32(-$key) < \count($this->negativePlatformToGameKeyMapping)))) {
            $this->negativePlatformToGameKeyMapping[\JR::i32(-$key)] = $gameKey;
        } else if (($key > 0)) {
            if ((\JR::same($this->platformToGameKeyMapping[$key], $this->gameKeyFactory->NONE))) {
                $this->platformToGameKeyMapping[$key] = $gameKey;
            }
        } else {
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($gameKey->toString_0())->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COLON_SEP)->appendint_1($key)->toString_0(), $this, $this->commonStrings->INIT, (new \java\lang\Exception())->jinit_Exception_0());
        }
    }
    public function getSmallestCanvasGameKeyCode_1($canvas) {
        $nextKey = 0;
        $smallestKey = 0;
        $index = \count($this->mappedGameKeys);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $nextKey = $canvas->getKeyCode_1($this->mappedGameKeys[$index]->getId_0());
            if (($nextKey < $smallestKey)) {
                $smallestKey = $nextKey;
            }
        }
        return $smallestKey;
    }
    public function init_1($canvas) {
        try {
            $negativePlatformToGameKeyMapping = \JR::newArray(0, null);
            $smallestKey = $this->getSmallestCanvasGameKeyCode_1($canvas);
            if (($smallestKey < 0)) {
                $smallestKey = \JR::i32($smallestKey - 1);
                if (($smallestKey < -256)) {
                    $smallestKey = -256;
                }
                $negativePlatformToGameKeyMapping = \JR::newArray(\JR::i32(-$smallestKey), null);
                $index = \count($negativePlatformToGameKeyMapping);
                for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
                    $negativePlatformToGameKeyMapping[$index] = $this->gameKeyFactory->NONE;
                }
                $this->negativePlatformToGameKeyMapping = $negativePlatformToGameKeyMapping;
            }
            $index = \count($this->mappedGameKeys);
            for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
                $this->initGameKey_2($canvas, $this->mappedGameKeys[$index]);
            }
        } catch (\Throwable $jxN78368) {
            $jcN78368 = \JR::caught($jxN78368);
            if (true) {
                $t = $jcN78368;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->INIT, $t);
            } else {
                throw $jxN78368;
            }
        }
    }
    public function getInstanceForCanvas_2($canvas, $id) {
        if ((($id >= 0) && ($id < \count($this->platformToGameKeyMapping)))) {
            return $this->platformToGameKeyMapping[$id];
        } else if ((($id < 0) && (\JR::i32(-$id) < \count($this->negativePlatformToGameKeyMapping)))) {
            return $this->negativePlatformToGameKeyMapping[\JR::i32(-$id)];
        } else {
            return $this->gameKeyFactory->NONE;
        }
    }
    public function getInstance_1($id) {
        if ((($id >= 0) && ($id < \count($this->platformToGameKeyMapping)))) {
            return $this->platformToGameKeyMapping[$id];
        } else if ((($id < 0) && (\JR::i32(-$id) < \count($this->negativePlatformToGameKeyMapping)))) {
            return $this->negativePlatformToGameKeyMapping[\JR::i32(-$id)];
        } else {
            return $this->gameKeyFactory->NONE;
        }
    }
}

\org\allbinary\game\input\mapping\InputToGameKeyMapping::jclinit();

