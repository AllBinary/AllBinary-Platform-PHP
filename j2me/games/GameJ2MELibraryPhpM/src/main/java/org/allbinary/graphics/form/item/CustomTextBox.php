<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form\item;

class CustomTextBox extends \org\allbinary\game\displayable\canvas\GameCommandCanvas implements \org\allbinary\game\input\event\RawKeyEventListener {
    public $textFieldItem = null;
    public $inputFactory = null;
    public static $jci_CustomTextBox = false;

    public static function jclinit() {
        if (self::$jci_CustomTextBox) {
            return;
        }
        self::$jci_CustomTextBox = true;
    }

    public function initFields_CustomTextBox() {
        $this->inputFactory = \org\allbinary\game\input\InputFactory::getInstance_0();
        return $this;
    }
    public function jinit_CustomTextBox_8($cmdListener, $label, $text, $maxSize, $constraints, $font, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_GameCommandCanvas_4($cmdListener, $label, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_CustomTextBox();
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $textFieldItem = (new \org\allbinary\graphics\form\item\ABTextFieldItem())->jinit_ABTextFieldItem_10($this, (new \org\allbinary\graphics\form\item\validation\TextItemVisitor())->jinit_TextItemVisitor_0(), $stringUtil->EMPTY_STRING, $stringUtil->EMPTY_STRING, $maxSize, 0, $stringUtil->EMPTY_STRING, $font, $backgroundBasicColor, $foregroundBasicColor);
        $textFieldItem->setString_1($text);
        $this->textFieldItem = $textFieldItem;
        $this->setTitle_1($label);
        return $this;
    }
    public function submit_0() {
    }
    public function onEventRaw_3($keyCode, $deviceId, $repeated) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonStrings->START)->appendint_1($keyCode)->toString_0(), $this, 'onEvent');
        $this->keyPressedByDevice_2($keyCode, $deviceId);
    }
    public function keyPressed_1($keyCode) {
        $this->keyPressedByDevice_2($keyCode, 0);
    }
    public function keyReleased_1($keyCode) {
        $this->keyReleasedByDevice_2($keyCode, 0);
    }
    public function keyRepeated_1($keyCode) {
        $this->keyRepeatedByDevice_2($keyCode, 0);
    }
    public function keyPressedByDevice_2($keyCode, $deviceId) {
        try {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->appendint_1($keyCode)->toString_0(), $this, $this->gameInputStrings->KEY_PRESSED);
            $platformKeyFactory = \org\allbinary\game\input\PlatformKeyFactory::getInstance_0();
            $input = $this->inputFactory->getInstanceById_1($keyCode);
            if ($platformKeyFactory->isSubmission_1($input)) {
                $this->submit_0();
            } else {
                $this->textFieldItem->keyPressed_1($keyCode);
            }
        } catch (\Throwable $jxN84479) {
            $jcN84479 = \JR::caught($jxN84479);
            if (($jcN84479 instanceof \java\lang\Exception)) {
                $e = $jcN84479;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->gameInputStrings->KEY_PRESSED, $e);
            } else {
                throw $jxN84479;
            }
        }
    }
    public function keyReleasedByDevice_2($keyCode, $deviceId) {
    }
    public function paint_1($graphics) {
        $graphics->setColor_1($this->backgroundColor);
        $graphics->fillRect_4(0, 0, $this->displayInfo->getLastWidth_0(), $this->displayInfo->getLastHeight_0());
        $graphics->setColor_1($this->foregroundColor);
        if ((!\org\allbinary\J2MEUtil::isJ2ME_0())) {
            $graphics->drawString_4($this->getTitle_0(), 8, 1, 0);
        }
        $this->paintXY_3($graphics, 8, \JR::i32($graphics->getFont_0()->getHeight_0() + 2));
        parent::paint_1($graphics);
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->textFieldItem->paintXY_3($graphics, $x, $y);
    }
    public function getTextFieldItem_0() {
        return $this->textFieldItem;
    }
}

\org\allbinary\graphics\form\item\CustomTextBox::jclinit();

