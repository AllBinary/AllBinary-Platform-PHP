<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\workflow;

class WorkFlowData extends \java\lang\Object_ {
    public $WORKFLOWS = null;
    public $WORKFLOW = null;
    public $NAME = null;
    public $DATA = null;
    public static $jci_WorkFlowData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_WorkFlowData) {
            return;
        }
        self::$jci_WorkFlowData = true;
        self::$instance = (new \org\allbinary\logic\control\workflow\WorkFlowData())->jinit_WorkFlowData_0();
    }

    public function initFields_WorkFlowData() {
        $this->WORKFLOWS = 'WORKFLOWS';
        $this->WORKFLOW = 'WORKFLOW';
        $this->NAME = 'WORKFLOW_NAME';
        $this->DATA = 'WORKFLOW_DATA';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_WorkFlowData_0() {
        $this->jinit_Object_0();
        $this->initFields_WorkFlowData();
        return $this;
    }
}

\org\allbinary\logic\control\workflow\WorkFlowData::jclinit();

