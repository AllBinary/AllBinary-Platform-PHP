<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\paint\help;

class InputMappingHelpPaintable extends \org\allbinary\game\paint\help\HelpPaintable {
    public $logUtil = null;
    public $commonStrings = null;
    public $commonSeps = null;
    public $stringUtil = null;
    public $basicColorFactory = null;
    public $NONE = null;
    public $EMPTY_STRING = null;
    public $gameInputMappingArray = null;
    public $keyMappingArray = null;
    public $actionBasicColor = null;
    public $inputBasicColorArray = null;
    public $selectedBasicColor = null;
    public $updateMyFontProperties = null;
    public static $jci_InputMappingHelpPaintable = false;
    public static $AND = ' and ';
    public static $SEP = ', ';
    public static $MORE_THAN_TWO_IN_LIST_AND = ', and ';

    public static function jclinit() {
        if (self::$jci_InputMappingHelpPaintable) {
            return;
        }
        self::$jci_InputMappingHelpPaintable = true;
    }

    public function initFields_InputMappingHelpPaintable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $this->NONE = \org\allbinary\game\input\GameKeyFactory::getInstance_0()->NONE;
        $this->EMPTY_STRING = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->keyMappingArray = \JR::newArray(0, null);
        $this->actionBasicColor = \org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ZERO_ARRAY;
        $this->inputBasicColorArray = \JR::newArray2(0, 0, null);
        $this->updateMyFontProperties = (new \org\allbinary\game\paint\help\UpdateMyFontProperties())->jinit_UpdateMyFontProperties_0();
        return $this;
    }
    public function jinit_InputMappingHelpPaintable_3($gameInputMappingArray, $backgroundBasicColor, $basicColor) {
        $this->jinit_HelpPaintable_3('Input Mapping', $backgroundBasicColor, $basicColor);
        $this->initFields_InputMappingHelpPaintable();
        $this->gameInputMappingArray = $gameInputMappingArray;
        $this->update_2($this->NONE, $this->NONE);
        if (((\JR::same($backgroundBasicColor, $this->basicColorFactory->WHITE)) || (\JR::same($basicColor, $this->basicColorFactory->WHITE)))) {
            $this->selectedBasicColor = $this->basicColorFactory->RED;
        } else {
            $this->selectedBasicColor = $this->basicColorFactory->WHITE;
        }
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $updateMyFontProperties = (new \org\allbinary\game\paint\help\UpdateMyFontProperties())->jinit_UpdateMyFontProperties_0();
        $updateMyFontProperties->charHeight = $font->getHeight_0();
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $inputInfo = $this->inputInfo;
        $size = \count($inputInfo);
        $updateMyFontProperties->actionStringArray = \JR::newArray($size, null);
        $updateMyFontProperties->keymappingBeginWidthArray = \JR::newArray($size, 0);
        $updateMyFontProperties->actionStringDeltaXArray = \JR::newArray($size, 0);
        $updateMyFontProperties->inputDeltaXArray = \JR::newArray2($size, 0, 0);
        $updateMyFontProperties->sepArray = \JR::newArray2($size, 0, null);
        $updateMyFontProperties->sepWidthArray = \JR::newArray2($size, 0, 0);
        $list = null;
        $keyMappings = null;
        $actionString = null;
        $input = null;
        $size2 = 0;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $list = $this->keyMappingArray[$index];
            $keyMappings = $this->get_1($list);
            $stringMaker->delete_2(0, $stringMaker->length_0());
            $actionString = $stringMaker->append_1($inputInfo[$index])->append_1($this->commonSeps->COLON)->append_1($this->commonSeps->SPACE)->append_1($this->commonSeps->SPACE)->toString_0();
            $updateMyFontProperties->actionStringArray[$index] = $actionString;
            $stringMaker->delete_2(0, $stringMaker->length_0());
            $updateMyFontProperties->keymappingBeginWidthArray[$index] = (\JR::shr($font->stringWidth_1($stringMaker->append_1($updateMyFontProperties->actionStringArray[$index])->append_1($keyMappings)->toString_0()), 1));
            $updateMyFontProperties->actionStringDeltaXArray[$index] = $font->stringWidth_1($actionString);
            $size2 = $list->size_0();
            $updateMyFontProperties->inputDeltaXArray[$index] = \JR::newArray($size2, 0);
            $updateMyFontProperties->sepArray[$index] = \JR::newArray($size2, null);
            $updateMyFontProperties->sepWidthArray[$index] = \JR::newArray($size2, 0);
            $index2 = 0;
            for (; ($index2 < $size2); $index2 = \JR::i32($index2 + 1)) {
                $input = $list->objectArray[$index2];
                $updateMyFontProperties->inputDeltaXArray[$index][$index2] = $font->stringWidth_1($input->getName_0());
                $updateMyFontProperties->sepArray[$index][$index2] = $this->EMPTY_STRING;
                if ((\JR::i32($index2 + 1) < $list->size_0())) {
                    if (($list->size_0() == 2)) {
                        $updateMyFontProperties->sepArray[$index][$index2] = self::$AND;
                    } else {
                        if ((\JR::i32($index2 + 2) == $list->size_0())) {
                            $updateMyFontProperties->sepArray[$index][$index2] = self::$MORE_THAN_TWO_IN_LIST_AND;
                        } else {
                            $updateMyFontProperties->sepArray[$index][$index2] = self::$SEP;
                        }
                    }
                }
                if ((!\JR::same($updateMyFontProperties->sepArray[$index][$index2], $this->EMPTY_STRING))) {
                    $updateMyFontProperties->sepWidthArray[$index][$index2] = $font->stringWidth_1($updateMyFontProperties->sepArray[$index][$index2]);
                }
            }
        }
        $this->updateMyFontProperties = $updateMyFontProperties;
        parent::updateMeasurement_1($graphics);
    }
    public function update_2($selectedGameKey, $selectedInput) {
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $this->logUtil->putF_3($stringMaker->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL)->append_1('selected GameKey: ')->append_1($this->stringUtil->toString_1($selectedGameKey))->append_1(' Input: ')->append_1($this->stringUtil->toString_1($selectedInput))->toString_0(), $this, $this->commonStrings->UPDATE);
        $gameKeyMapping = \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0();
        $size = \count($this->gameInputMappingArray);
        $keyInfo = \JR::newArray($size, null);
        $keyMappingArray = \JR::newArray($size, null);
        $actionBasicColor = \JR::newArray($size, null);
        $inputBasicColorArray = \JR::newArray($size, null);
        $gameInputMapping = null;
        $gameKey = null;
        $list = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $gameInputMapping = $this->gameInputMappingArray[$index];
            $gameKey = $gameInputMapping->getGameKey_0();
            $list = $gameKeyMapping->getInputMapping_0()->getMappedInput_1($gameKey);
            $size2 = $list->size_0();
            $inputBasicColorArray[$index] = \JR::newArray($size2, null);
            $index2 = 0;
            for (; ($index2 < $size2); $index2 = \JR::i32($index2 + 1)) {
                $inputBasicColorArray[$index][$index2] = $this->basicColor;
            }
            if (($gameKey === $selectedGameKey)) {
                $stringMaker->delete_2(0, $stringMaker->length_0());
                $this->logUtil->putF_3($stringMaker->append_1('Found: selected GameKey: ')->append_1($this->stringUtil->toString_1($selectedGameKey))->toString_0(), $this, $this->commonStrings->UPDATE);
                $actionBasicColor[$index] = $this->selectedBasicColor;
                $indexOfSelectedInput = $list->indexOf_1($selectedInput);
                if (($indexOfSelectedInput >= 0)) {
                    $stringMaker->delete_2(0, $stringMaker->length_0());
                    $this->logUtil->putF_3($stringMaker->append_1('Found: selected Input: ')->append_1($this->stringUtil->toString_1($selectedInput))->toString_0(), $this, $this->commonStrings->UPDATE);
                    $inputBasicColorArray[$index][$indexOfSelectedInput] = $this->selectedBasicColor;
                }
            } else {
                $actionBasicColor[$index] = $this->basicColor;
            }
            $keyInfo[$index] = $gameInputMapping->getName_0();
            $keyMappingArray[$index] = $list;
        }
        $this->keyMappingArray = $keyMappingArray;
        $this->actionBasicColor = $actionBasicColor;
        $this->inputBasicColorArray = $inputBasicColorArray;
        parent::setInputInfoP_1($keyInfo);
        $this->myFontProcessor = $this->updateMyFontProcessor;
    }
    public function get_1($keyList) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $key = null;
        $size = $keyList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $key = $keyList->objectArray[$index];
            $stringBuffer->append_1($key->getName_0());
            if ((\JR::i32($index + 1) < $keyList->size_0())) {
                if (($keyList->size_0() == 2)) {
                    $stringBuffer->append_1(self::$AND);
                } else {
                    if ((\JR::i32($index + 2) == $keyList->size_0())) {
                        $stringBuffer->append_1(self::$MORE_THAN_TWO_IN_LIST_AND);
                    } else {
                        $stringBuffer->append_1(self::$SEP);
                    }
                }
            }
        }
        return $stringBuffer->toString_0();
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $halfWidth = $this->displayInfo->getLastHalfWidth_0();
        $graphics->setColor_1(\JV::intValue_0($this->basicColor));
        $graphics->drawString_4($this->title, \JR::arith('MINUS', $halfWidth, $this->titleBeginWidth), $this->updateMyFontProperties->charHeight, $this->anchor);
        $inputInfo = $this->inputInfo;
        $size = \count($inputInfo);
        $y = 0;
        $deltaX = 0;
        $size2 = 0;
        $actionString = null;
        $input = null;
        $list = null;
        $sep = null;
        $beginWidth = 0;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $y = \JR::i32((\JR::i32($index + 3)) * $this->updateMyFontProperties->charHeight);
            $deltaX = 0;
            $list = $this->keyMappingArray[$index];
            $size2 = $list->size_0();
            $beginWidth = $this->updateMyFontProperties->keymappingBeginWidthArray[$index];
            $graphics->setColor_1(\JV::intValue_0($this->actionBasicColor[$index]));
            $actionString = $this->updateMyFontProperties->actionStringArray[$index];
            $graphics->drawString_4($actionString, \JR::i32(\JR::i32($halfWidth - $beginWidth) + $deltaX), $y, $this->anchor);
            $deltaX = \JR::i32($deltaX + $this->updateMyFontProperties->actionStringDeltaXArray[$index]);
            $index2 = 0;
            for (; ($index2 < $size2); $index2 = \JR::i32($index2 + 1)) {
                $input = $list->objectArray[$index2];
                $graphics->setColor_1(\JV::intValue_0($this->inputBasicColorArray[$index][$index2]));
                $graphics->drawString_4($input->getName_0(), \JR::i32(\JR::i32($halfWidth - $beginWidth) + $deltaX), $y, $this->anchor);
                $deltaX = \JR::i32($deltaX + $this->updateMyFontProperties->inputDeltaXArray[$index][$index2]);
                $sep = $this->updateMyFontProperties->sepArray[$index][$index2];
                $graphics->setColor_1(\JV::intValue_0($this->basicColor));
                $graphics->drawString_4($sep, \JR::i32(\JR::i32($halfWidth - $beginWidth) + $deltaX), $y, $this->anchor);
                $deltaX = \JR::i32($deltaX + $this->updateMyFontProperties->sepWidthArray[$index][$index2]);
            }
        }
    }
}

\org\allbinary\game\paint\help\InputMappingHelpPaintable::jclinit();

