<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageWaitCompleteUtil extends \org\allbinary\media\image\ImageCompleteUtil {
    public $logUtil = null;
    public $timeDelayHelper = null;
    public $allTimeDelayHelper = null;
    public static $jci_ImageWaitCompleteUtil = false;

    public static function jclinit() {
        if (self::$jci_ImageWaitCompleteUtil) {
            return;
        }
        self::$jci_ImageWaitCompleteUtil = true;
    }

    public function initFields_ImageWaitCompleteUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->timeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(18000);
        $this->allTimeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(120000);
        return $this;
    }
    public function jinit_ImageWaitCompleteUtil_0() {
        $this->jinit_ImageCompleteUtil_0();
        $this->initFields_ImageWaitCompleteUtil();
        return $this;
    }
    public function waitForImage_2($image, $name) {
        $this->timeDelayHelper->setStartTimeTNT_0();
        $this->waitForATime_3($image, $name, $this->timeDelayHelper);
    }
    public function handleTimeout_1($name) {
        if ($this->timeDelayHelper->isTimeTNT_0()) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('isReady: Timeout Waiting or GameHtmlHasLoadedResourcesProcessor does not have this Image: ' . \JR::s($name))));
        }
    }
    public function waitForATime_3($image, $name, $timeDelayHelper) {
        $playnImage = $image;
        $playnCoreImage = $playnImage->getImage_0();
        while (((!$playnCoreImage->isReady_0()) || (\JR::arith('PLUS', $playnCoreImage->width_0(), $playnCoreImage->height_0()) <= 0))) {
            if ($timeDelayHelper->isTimeTNT_0()) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('waitFor: Timeout Waiting or GameHtmlHasLoadedResourcesProcessor does not have this Image: ' . \JR::s($name))));
            }
        }
        if ((!$image->isReady_0())) {
            $image->init_1($image->getImage_0());
        }
    }
    public function waitForAll_0() {
        $this->allTimeDelayHelper->setStartTimeTNT_0();
        $hashtable = \org\allbinary\image\GameFeatureImageCacheFactory::getInstance_0()->getHashtableP_0();
        $objectArray = \org\allbinary\util\HashtableUtil::getInstance_0()->getKeysAsArray_1($hashtable);
        $size = \count($objectArray);
        \org\allbinary\logic\communication\log\PreLogUtil::put_3(('Image Total: ' . ($size)), $this, 'waitForAll');
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->waitForATime_3($hashtable->get_1($objectArray[$index]), $objectArray[$index], $this->allTimeDelayHelper);
        }
    }
}

\org\allbinary\media\image\ImageWaitCompleteUtil::jclinit();

