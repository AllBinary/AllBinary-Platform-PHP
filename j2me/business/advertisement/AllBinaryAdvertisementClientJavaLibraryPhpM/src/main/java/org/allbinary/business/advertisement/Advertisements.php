<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement;

class Advertisements extends \java\lang\Object_ {
    public $bannerList = null;
    public $pageList = null;
    public $myRandomFactory = null;
    public static $jci_Advertisements = false;

    public static function jclinit() {
        if (self::$jci_Advertisements) {
            return;
        }
        self::$jci_Advertisements = true;
    }

    public function initFields_Advertisements() {
        $this->bannerList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->pageList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->myRandomFactory = \org\allbinary\game\rand\MyRandomFactory::getInstance_0();
        return $this;
    }

    public function jinit_Advertisements_0() {
        $this->jinit_Object_0();
        $this->initFields_Advertisements();
        return $this;
    }
    public function addPage_1($advertisementProcessorInterface) {
        if ((!$this->pageList->contains_1($advertisementProcessorInterface))) {
            $this->pageList->add_1($advertisementProcessorInterface);
        }
    }
    public function startRandomPage_0() {
        $size = $this->pageList->size_0();
        if (($size > 0)) {
            $random = $this->myRandomFactory->getAbsoluteNextInt_1($size);
            $advertisementProcessorInterface = $this->pageList->objectArray[$random];
            $advertisementProcessorInterface->start_0();
        }
    }
    public function processRandomPage_0() {
        if (\org\allbinary\logic\system\security\licensing\LockedUtil::getInstance_0()->isLocked_0()) {
            $size = $this->pageList->size_0();
            if (($size > 0)) {
                $random = $this->myRandomFactory->getAbsoluteNextInt_1($size);
                $advertisementProcessorInterface = $this->pageList->objectArray[$random];
                $advertisementProcessorInterface->process_0();
            }
        }
    }
    public function stopAllPage_0() {
        $index = $this->pageList->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $advertisementProcessorInterface = $this->pageList->objectArray[$index];
            $advertisementProcessorInterface->stop_0();
        }
    }
    public function addBanner_1($advertisementProcessorInterface) {
        if ((!$this->bannerList->contains_1($advertisementProcessorInterface))) {
            $this->bannerList->add_1($advertisementProcessorInterface);
        }
    }
    public function startAll_0() {
        $index = $this->bannerList->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $advertisementProcessorInterface = $this->bannerList->objectArray[$index];
            $advertisementProcessorInterface->start_0();
        }
    }
    public function stopAllBanner_0() {
        $index = $this->bannerList->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $advertisementProcessorInterface = $this->bannerList->objectArray[$index];
            $advertisementProcessorInterface->stop_0();
        }
    }
    public function getBanner_1($index) {
        $advertisementProcessorInterface = $this->bannerList->objectArray[$index];
        return $advertisementProcessorInterface;
    }
    public function stopAll_0() {
        $this->stopAllBanner_0();
        $this->stopAllPage_0();
    }
}

\org\allbinary\business\advertisement\Advertisements::jclinit();

