<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class GameInputMappingInstructionsCanvas extends \org\allbinary\game\displayable\canvas\GameCommandCanvas {
    public $drawStringUtil = null;
    public $TITLE = null;
    public $instructions = null;
    public $colorFillPaintable = null;
    public $anchor = 0;
    public static $jci_GameInputMappingInstructionsCanvas = false;
    public static $DISPLAY = null;
    public static $CLOSE = null;
    public static $NAME = 'GameInputMappingInstructionsCanvas';

    public static function jclinit() {
        if (self::$jci_GameInputMappingInstructionsCanvas) {
            return;
        }
        self::$jci_GameInputMappingInstructionsCanvas = true;
        self::$DISPLAY = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Help', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        self::$CLOSE = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Close', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
    }

    public function initFields_GameInputMappingInstructionsCanvas() {
        $this->drawStringUtil = \org\allbinary\graphics\draw\DrawStringUtil::getInstance_0();
        $this->TITLE = 'Input Instructions';
        $this->instructions = \JR::arr(['Add Input Mapping:', '1. Select the desired action by generating a currently defined input for a given action.', '(Example: Press the \'1\' key to select the Fire action)', '2. Make the newly desired input for the selected action.', '(Example: Press \'f\' to add it to the selected action)', 'Note: If the input is already mapped to another action then it will not be added. You', 'will need to deleted from the other action before adding it to another.', 'Warning: Not all keys map for a given platform and show as Unknown.', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, 'Remove Input Mapping:', '1. Select the desired action by generating a currently defined input for a given action.', '(Example: Press the key \'1\' to select the Fire action)', '2. Select a mapped input for the selected action.', '(Example: Press the key \'1\' to select the \'1\' key input for the selected Fire action)', '3. Press the Delete Key.']);
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public function jinit_GameInputMappingInstructionsCanvas_2($commandListener, $allBinaryGameLayerManager) {
        $this->jinit_GameCommandCanvas_4($commandListener, self::$NAME, $allBinaryGameLayerManager->getBackgroundBasicColor_0(), $allBinaryGameLayerManager->getForegroundBasicColor_0());
        $this->initFields_GameInputMappingInstructionsCanvas();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->colorFillPaintable = \org\allbinary\game\paint\ColorFillPaintableFactory::getInstance_0()->getInstance_2($allBinaryGameLayerManager->getBackgroundBasicColor_0(), false);
        return $this;
    }
    public function initCommands_1($cmdListener) {
        $this->removeAllCommands_0();
        $this->addCommand_1(self::$CLOSE);
        $this->setCommandListener_1($cmdListener);
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $this->colorFillPaintable->paint_1($graphics);
        $halfWidth = $this->displayInfo->getLastHalfWidth_0();
        $beginWidth = (\JR::shr($graphics->getFont_0()->stringWidth_1($this->TITLE), 1));
        $graphics->setColor_1($this->foregroundColor);
        $graphics->drawString_4($this->TITLE, \JR::i32($halfWidth - $beginWidth), $this->fontHeight, $this->anchor);
        $this->drawStringUtil->drawCenterStrings_6($graphics, $this->instructions, $this->displayInfo->getLastWidth_0(), $this->fontHeight, $halfWidth, \JR::arith('MULTIPLY', 3, $this->fontHeight));
        parent::paint_1($graphics);
    }
}

\org\allbinary\game\displayable\canvas\GameInputMappingInstructionsCanvas::jclinit();

