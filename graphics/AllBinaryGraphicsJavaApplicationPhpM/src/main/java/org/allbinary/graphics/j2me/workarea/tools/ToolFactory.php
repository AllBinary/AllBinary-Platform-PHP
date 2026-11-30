<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\tools;

class ToolFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $selectedTool = null;
    public $tool = null;
    public $SELECTED_LABEL = null;
    public static $jci_ToolFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ToolFactory) {
            return;
        }
        self::$jci_ToolFactory = true;
        self::$instance = (new \org\allbinary\graphics\j2me\workarea\tools\ToolFactory())->jinit_ToolFactory_0();
    }

    public function initFields_ToolFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->selectedTool = null;
        $this->tool = null;
        $this->SELECTED_LABEL = 'Selected: ';
        return $this;
    }

    public function jinit_ToolFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ToolFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function setSelectedTool_1($tool) {
        try {
            \org\allbinary\graphics\j2me\StatusFactory::getInstance_0()->setStatus_1((\JR::s($this->SELECTED_LABEL) . \JR::s($tool)));
            $this->tool = $tool;
        } catch (\Throwable $jxN67923) {
            $jcN67923 = \JR::caught($jxN67923);
            if (($jcN67923 instanceof \java\lang\Exception)) {
                $e = $jcN67923;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setSelectionTool', $e);
            } else {
                throw $jxN67923;
            }
        }
    }
    public function getSelectedToolFactory_0() {
        \org\allbinary\graphics\j2me\StatusFactory::getInstance_0()->setStatus_1(('Tool In Use: ' . \JR::s($this->tool)));
        if (($this->tool !== null)) {
            $this->selectedTool = \org\allbinary\graphics\j2me\workarea\tools\GraphicItemFactory::getInstance_0()->getInstance_1($this->tool);
            $this->logUtil->putF_3(('New Tool: ' . \JR::str($this->selectedTool)), $this, 'getSelectedToolFactory');
            return $this->selectedTool;
        } else {
            return null;
        }
    }
}

\org\allbinary\graphics\j2me\workarea\tools\ToolFactory::jclinit();

