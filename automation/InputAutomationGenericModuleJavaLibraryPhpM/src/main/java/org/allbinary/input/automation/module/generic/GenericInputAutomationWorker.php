<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic;

class GenericInputAutomationWorker extends \org\allbinary\input\automation\module\AbstractInputAutomationWorker {
    public $logUtil = null;
    public $PROCESS_DATA_WORKER_RESULTS = null;
    public $lastFrame = null;
    public $frame = null;
    public $genericProfile = null;
    public static $jci_GenericInputAutomationWorker = false;

    public static function jclinit() {
        if (self::$jci_GenericInputAutomationWorker) {
            return;
        }
        self::$jci_GenericInputAutomationWorker = true;
    }

    public function initFields_GenericInputAutomationWorker() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->PROCESS_DATA_WORKER_RESULTS = 'processDataWorkerResults';
        $this->lastFrame = \JR::box('Long', -1);
        return $this;
    }
    public function jinit_GenericInputAutomationWorker_4($inputAutomationActionInterface, $genericProfile, $motionRectangleConstraintsInterface, $imageComparatorConstraintsInterface) {
        $this->jinit_AbstractInputAutomationWorker_1($inputAutomationActionInterface);
        $this->initFields_GenericInputAutomationWorker();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->setCaptureWorker_1(\org\allbinary\input\automation\module\generic\GenericProfileCaptureWorkerFactory::getInstance_1($genericProfile));
        $this->setInputAutomationActionInterface_1($inputAutomationActionInterface);
        $this->setImageComparisonWorker_1((new \org\allbinary\media\image\comparison\ImageComparisonWorker())->jinit_ImageComparisonWorker_1($imageComparatorConstraintsInterface));
        $this->setMotionRectanglesWorker_1((new \org\allbinary\media\image\comparison\motion\MotionRectanglesWorker())->jinit_MotionRectanglesWorker_1($motionRectangleConstraintsInterface));
        $this->setGenericProfile_1($genericProfile);
        $vector = $this->getGenericProfile_0()->getGenericProfileDataWorkerTypeVector_0();
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $genericProfileDataWorkerType = $vector->get_1($index);
            $this->logUtil->putF_3(('Adding Listener: ' . \JR::str($genericProfileDataWorkerType)), $this, $this->commonStrings->CONSTRUCTOR);
            if ((\JR::same($genericProfileDataWorkerType, \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileDataWorkerType::$COMPARISON))) {
                $this->getCaptureWorker_0()->addListenerInterface_1($this->getImageComparisonWorker_0());
            } else if ((\JR::same($genericProfileDataWorkerType, \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileDataWorkerType::$MOTION))) {
                $this->getImageComparisonWorker_0()->addListenerInterface_1($this->getMotionRectanglesWorker_0());
            }
        }
        return $this;
    }
    public function processDataWorkerResults_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->PROCESS_DATA_WORKER_RESULTS);
        $this->waitForDataWorkers_0();
        $cacheInterface = \org\allbinary\input\media\image\capture\CapturedBufferedImagesCacheSingleton::getInstance_0();
        $keyArray = $cacheInterface->keySet_0()->toArray_0();
        if ((\count($keyArray) > 0)) {
            $this->logUtil->putF_3('Image Available', $this, $this->PROCESS_DATA_WORKER_RESULTS);
            $this->setFrame_1($keyArray[\JR::i32(\count($keyArray) - 1)]);
            if (($this->getFrame_0() > $this->lastFrame)) {
                $this->logUtil->putF_3(('Processing new frame: ' . \JR::str($this->getFrame_0())), $this, $this->PROCESS_DATA_WORKER_RESULTS);
                $hashMap = $this->getGenericProfile_0()->getGenericProfileActions_0()->getHashMap_0();
                $set = $hashMap->keySet_0();
                $this->logUtil->putF_3((('Processing ' . ($set->size_0())) . 'Actions'), $this, $this->PROCESS_DATA_WORKER_RESULTS);
                $actionNameArray = $set->toArray_0();
                $size = \count($actionNameArray);
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $actionNameString = $actionNameArray[$index];
                    $this->logUtil->putF_3(('Processing Action: ' . \JR::s($actionNameString)), $this, $this->PROCESS_DATA_WORKER_RESULTS);
                    $genericProfileAction = $hashMap->get_1($actionNameString);
                    $genericProfileActionScript = $genericProfileAction->getGenericProfileActionScript_0();
                    $vector = $genericProfileActionScript->getProfileActionConditionInterfaceVector_0();
                    \org\allbinary\input\automation\module\generic\CaptureWorkerUtil::processProfileActionConditions_2($vector, $this->getFrame_0());
                }
                $this->lastFrame = $this->getFrame_0();
            }
        } else {
            $this->logUtil->putF_3('Image Not Available', $this, $this->PROCESS_DATA_WORKER_RESULTS);
        }
    }
    public function process_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->PROCESS);
        $this->startDataWorkers_0();
        $this->processDataWorkerResults_0();
    }
    public function getGenericProfile_0() {
        return $this->genericProfile;
    }
    public function setGenericProfile_1($genericProfile) {
        $this->genericProfile = $genericProfile;
    }
    public function getFrame_0() {
        return $this->frame;
    }
    public function setFrame_1($frame) {
        $this->frame = $frame;
    }
}

\org\allbinary\input\automation\module\generic\GenericInputAutomationWorker::jclinit();

