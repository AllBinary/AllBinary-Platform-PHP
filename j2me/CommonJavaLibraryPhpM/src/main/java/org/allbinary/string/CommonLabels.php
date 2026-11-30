<?php
// Generated Code Do Not Modify
namespace org\allbinary\string;

class CommonLabels extends \java\lang\Object_ {
    public $WIDTH_LABEL = null;
    public $HEIGHT_LABEL = null;
    public $END_LABEL = null;
    public $TOTAL_LABEL = null;
    public $INDEX_LABEL = null;
    public $START_LABEL = null;
    public $COMMAND_LABEL = null;
    public $NAME_LABEL = null;
    public $START = null;
    public $ELAPSED = null;
    public $CURRENT = null;
    public $NEXT = null;
    public $ITEM_LABEL = null;
    public $RESULT_ = null;
    public $COLON_SEP = null;
    public static $jci_CommonLabels = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CommonLabels) {
            return;
        }
        self::$jci_CommonLabels = true;
        self::$instance = (new \org\allbinary\string\CommonLabels())->jinit_CommonLabels_0();
    }

    public function initFields_CommonLabels() {
        $this->WIDTH_LABEL = ' Width: ';
        $this->HEIGHT_LABEL = ' Height: ';
        $this->END_LABEL = 'End: ';
        $this->TOTAL_LABEL = 'Total: ';
        $this->INDEX_LABEL = 'index: ';
        $this->START_LABEL = 'Start: ';
        $this->COMMAND_LABEL = 'Command: ';
        $this->NAME_LABEL = 'Name: ';
        $this->START = $this->START_LABEL;
        $this->ELAPSED = ' Elapsed: ';
        $this->CURRENT = ' Current: ';
        $this->NEXT = 'Next';
        $this->ITEM_LABEL = 'Item: ';
        $this->RESULT_ = 'Result: ';
        $this->COLON_SEP = ': ';
        return $this;
    }

    public function jinit_CommonLabels_0() {
        $this->jinit_Object_0();
        $this->initFields_CommonLabels();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\string\CommonLabels::jclinit();

