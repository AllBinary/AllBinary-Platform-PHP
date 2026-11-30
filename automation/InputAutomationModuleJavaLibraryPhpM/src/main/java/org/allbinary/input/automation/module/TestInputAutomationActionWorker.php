<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module;

class TestInputAutomationActionWorker extends \org\allbinary\input\automation\module\AbstractInputAutomationWorker {
    public $logUtil = null;
    public $sleep = 0;
    public static $jci_TestInputAutomationActionWorker = false;

    public static function jclinit() {
        if (self::$jci_TestInputAutomationActionWorker) {
            return;
        }
        self::$jci_TestInputAutomationActionWorker = true;
    }

    public function initFields_TestInputAutomationActionWorker() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TestInputAutomationActionWorker_4($sleep, $inputAutomationActionInterface, $imageComparatorConstraintsInterface, $motionRectangleConstraintsInterface) {
        $this->jinit_AbstractInputAutomationWorker_1($inputAutomationActionInterface);
        $this->initFields_TestInputAutomationActionWorker();
        $this->logUtil->putF_3('BasicTestAttackWorder', $this, $this->commonStrings->CONSTRUCTOR);
        $this->sleep = $sleep;
        return $this;
    }
    public function processBetweenWorkers_0() {
        \java\lang\Thread::sleep_1(2000);
    }
    public function process_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->PROCESS);
        $hashtable = \org\allbinary\input\automation\robot\InputRobotFactory::getInstance_0()->get_0();
        $set = $hashtable->keySet_0();
        $inputTypeNameArray = $set->toArray_0();
        $size = \count($inputTypeNameArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $inputTypeNameString = $inputTypeNameArray[$index];
            $robot = $hashtable->get_1($inputTypeNameString);
            if (($this->sleep > 0)) {
                \java\lang\Thread::sleep_1($this->sleep);
            }
        }
    }
}

\org\allbinary\input\automation\module\TestInputAutomationActionWorker::jclinit();

