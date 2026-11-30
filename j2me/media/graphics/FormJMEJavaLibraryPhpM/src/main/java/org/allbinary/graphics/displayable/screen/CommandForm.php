<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\screen;

class CommandForm extends \javax\microedition\lcdui\Form implements \org\allbinary\graphics\displayable\command\MyCommandInterface, \org\allbinary\game\displayable\canvas\MenuListener {
    public $logUtil = null;
    public $commonStrings = null;
    public $repaintProcessor = null;
    public $commandStack = null;
    public static $jci_CommandForm = false;
    public static $NULL_COMMAND_FORM = null;

    public static function jclinit() {
        if (self::$jci_CommandForm) {
            return;
        }
        self::$jci_CommandForm = true;
        self::$NULL_COMMAND_FORM = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_CommandForm() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->repaintProcessor = \org\allbinary\graphics\displayable\screen\ScreenRepaintProcessorFactory::getInstance_0()->create_1($this);
        return $this;
    }
    public static function getNullCommandForm_0() {
        if ((\JR::same(self::$NULL_COMMAND_FORM, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$NULL_COMMAND_FORM = (new \org\allbinary\graphics\displayable\screen\CommandForm())->jinit_CommandForm_4(\javax\microedition\lcdui\NullCommandListener::$NULL_COMMAND_LISTENER, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE);
        }
        return self::$NULL_COMMAND_FORM;
    }
    public function jinit_CommandForm_4($commandListener, $formTitle, $backgrounBasicColor, $foregroundBasicColor) {
        $this->jinit_Form_1($formTitle);
        $this->initFields_CommandForm();
        $this->commandStack = \org\allbinary\logic\StdUtil::getInstance_0()->createStack_0();
        try {
            $this->repaintProcessor->process_0();
        } catch (\Throwable $jxN77153) {
            $jcN77153 = \JR::caught($jxN77153);
            if (($jcN77153 instanceof \java\lang\Exception)) {
                $e = $jcN77153;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN77153;
            }
        }
        return $this;
    }
    public function initCommands_1($cmdListener) {
    }
    public function open_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'open');
    }
    public function close_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CLOSE);
    }
    public function update_0() {
        $this->repaintProcessor->process_0();
    }
    public function getSourceId_0() {
        return 0;
    }
    public function addCommand_1($command) {
        $this->commandStack->push_1($command);
        parent::addCommand_1($command);
    }
    public function removeAllCommands_0() {
        $size = $this->commandStack->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            parent::removeCommand_1($this->commandStack->pop_0());
        }
    }
}

\org\allbinary\graphics\displayable\screen\CommandForm::jclinit();

