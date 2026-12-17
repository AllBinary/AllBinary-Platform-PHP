<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class ImageCache extends \org\allbinary\image\ImageCacheBase {
    public $tsUtil = null;
    public $concurrentImageLoadingProcessor = null;
    public $commonStrings = null;
    public $commonSeps = null;
    public $resourceUtil = null;
    public $gameGlobalsFactory = null;
    public $gdResources = null;
    public $loadNowList = null;
    public $loadSoonList = null;
    public $loadList = null;
    public $loadAfterList = null;
    public $lock = null;
    public $firstTime = false;
    public $totalLoaded = 0;
    public $progressEnded = false;
    public $hasAnyLazyAnimationFactories = false;
    public $processor = null;
    public $endProcessor = null;
    public $LOAD_IMAGE_FOR_ANIMATION = null;
    public static $jci_ImageCache = false;
    public static $NULL_IMAGE_CACHE = null;

    public static function jclinit() {
        if (self::$jci_ImageCache) {
            return;
        }
        self::$jci_ImageCache = true;
        self::$NULL_IMAGE_CACHE = (new \org\allbinary\image\ImageCache())->jinit_ImageCache_0();
    }

    public function initFields_ImageCache() {
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        $this->concurrentImageLoadingProcessor = (new \org\allbinary\thread\ConcurrentImageLoadingProcessor())->jinit_ConcurrentImageLoadingProcessor_1($this);
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->resourceUtil = \org\allbinary\data\resource\ResourceUtil::getInstance_0();
        $this->gameGlobalsFactory = \org\allbinary\canvas\GameGlobalsFactory::getInstance_0();
        $this->gdResources = \org\allbinary\game\gd\resource\GDResources::getInstance_0();
        $this->loadNowList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->loadSoonList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->loadList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->loadAfterList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->lock = (new \org\allbinary\thread\SynchObject())->jinit_SynchObject_0();
        $this->firstTime = true;
        $this->totalLoaded = 0;
        $this->progressEnded = false;
        $this->hasAnyLazyAnimationFactories = false;
        $this->processor = (new \org\allbinary\image\ImageCache_FirstProcessor())->jinit_ImageCache_FirstProcessor_0($this);
        $this->endProcessor = \org\allbinary\canvas\Processor::getInstance_0();
        $this->LOAD_IMAGE_FOR_ANIMATION = 'Load Image Animation';
        return $this;
    }
    public function jinit_ImageCache_0() {
        $this->jinit_ImageCacheBase_0();
        $this->initFields_ImageCache();
        return $this;
    }
    public function firstProcess_0() {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $isHTML = \org\allbinary\J2MEUtil::isHTML_0();
        if ($isHTML) {
            $this->processor = \org\allbinary\canvas\Processor::getInstance_0();
            $this->endProcessor = (new \org\allbinary\image\ImageCache_HTMLEndProcessor())->jinit_ImageCache_HTMLEndProcessor_0($this);
        } else {
            $this->processor = (new \org\allbinary\image\ImageCache_NotHTMLProcessor())->jinit_ImageCache_NotHTMLProcessor_0($this);
            $this->endProcessor = (new \org\allbinary\image\ImageCache_NotHTMLEndProcessor())->jinit_ImageCache_NotHTMLEndProcessor_0($this);
            try {
                $this->runTask_0();
            } catch (\Throwable $jxN94370) {
                $jcN94370 = \JR::caught($jxN94370);
                if (($jcN94370 instanceof \java\lang\Exception)) {
                    $e = $jcN94370;
                $logUtil->putF_3($this->commonStrings->EXCEPTION, $this, $this->commonStrings->END_METHOD_NAME);
                } else {
                    throw $jxN94370;
                }
            }
        }
    }
    public function addListener_1($renderer) {
    }
    public function waitForLoadNow_0() {
        if ($this->firstTime) {
            $abToGBUtil = \org\allbinary\game\canvas\ABToGBUtil::getInstance_0();
            $abCanvas = $abToGBUtil->abCanvas;
            while ((($this->loadNowList->isEmpty_0() && (((!$abCanvas->isInitialized_0()) || (($abCanvas->isInitialized_0() && $this->hasAnyLazyAnimationFactories))))) && (!$this->progressEnded))) {
                \java\lang\Thread::sleep_1(120);
            }
            $this->firstTime = false;
        }
    }
    public function loadImageForAnimation_0() {
        $lazyImageRotationAnimation = null;
        {
            if ($this->loadNowList->isEmpty_0()) {
                $this->endProcessor->process_0();
                if ($this->loadSoonList->isEmpty_0()) {
                    if ($this->loadAfterList->isEmpty_0()) {
                        if ($this->firstTime) {
                        } else if ($this->gameGlobalsFactory->newCanvas) {
                        } else {
                            $this->loadNextImage_0();
                        }
                        return;
                    } else {
                        $lazyImageRotationAnimation = $this->loadAfterList->get_1(0);
                        if ($this->loadImageForLazyAnimation_1($lazyImageRotationAnimation)) {
                            $this->loadAfterList->remove_1($lazyImageRotationAnimation);
                        }
                    }
                } else {
                    $lazyImageRotationAnimation = $this->loadSoonList->get_1(0);
                    if ($this->loadImageForLazyAnimation_1($lazyImageRotationAnimation)) {
                        $this->loadSoonList->remove_1($lazyImageRotationAnimation);
                    }
                }
                return;
            }
            $lazyImageRotationAnimation = $this->loadNowList->get_1(0);
        }
        if ($this->loadImageForLazyAnimation_1($lazyImageRotationAnimation)) {
            {
                $this->loadNowList->remove_1($lazyImageRotationAnimation);
            }
            if (($lazyImageRotationAnimation->layoutIndex != 0)) {
                $list = $this->getAssociated_1($lazyImageRotationAnimation);
                {
                    $size = $list->size_0();
                    if (($size > 0)) {
                        $this->loadSoonList->addAllList_1($list);
                    }
                }
            }
            $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
            $isHTML = \org\allbinary\J2MEUtil::isHTML_0();
            if (($this->loadNowList->isEmpty_0() && (((!$isHTML) || $this->firstTime)))) {
                $progressCanvas->endFromInitialLazyLoadingComplete_0();
            } else {
                if ((\JR::irem($this->totalLoaded, 10) == 0)) {
                    $progressCanvas->addNormalPortion_2(1, $this->LOAD_IMAGE_FOR_ANIMATION);
                }
            }
        }
    }
    public function loadImages_0() {
        while (((!$this->loadList->isEmpty_0()) || (!$this->loadNowList->isEmpty_0()))) {
            $this->loadImageForAnimations_0();
            $this->loadNextImage_0();
        }
    }
    public function loadImageForAnimations_0() {
        while ((!$this->loadNowList->isEmpty_0())) {
            $this->loadImageForAnimation_0();
        }
    }
    public function loadRemainingAnimations_0() {
        while (((!$this->loadAfterList->isEmpty_0()) || (!$this->loadNowList->isEmpty_0()))) {
            while ((!$this->loadNowList->isEmpty_0())) {
                $this->loadImageForAnimation_0();
            }
            $lazyImageRotationAnimation = null;
            {
                if ((!$this->loadAfterList->isEmpty_0())) {
                    $lazyImageRotationAnimation = $this->loadAfterList->removeAt_1(0);
                }
            }
            if (($lazyImageRotationAnimation !== null)) {
                $this->loadImageForLazyAnimation_1($lazyImageRotationAnimation);
            }
        }
    }
    public function loadImageForLazyAnimation_1($lazyImageRotationAnimation) {
        $image = $lazyImageRotationAnimation->animationInterfaceFactoryInterface->getImage_0();
        if ($this->loadImage_1($image)) {
            $lazyImageRotationAnimation->setRealAnimation_0();
            return true;
        }
        return false;
    }
    public function loadNextImage_0() {
        $image = null;
        {
            if (($this->loadList->size_0() == 0)) {
                return;
            }
            $image = $this->loadList->removeAt_1(0);
        }
        $this->loadImage_1($image);
    }
    public function loadImage_1($image) {
        if ($image->isReady_0()) {
            return true;
        } else {
            if (($image->getImage_0() !== null)) {
                if ($image->setReady_0()) {
                    if ($image->isReady_0()) {
                        $this->totalLoaded = \JR::i32($this->totalLoaded + 1);
                        return true;
                    }
                }
            } else {
                $key = $image->getName_0();
                $image2 = $this->creatImage_1($key);
                if ($image2->isReady_0()) {
                    $this->init_2($image, $image2);
                    return true;
                } else {
                    $image->setImage_1($image2->getImage_0());
                }
            }
        }
        return false;
    }
    public function init_2($image, $image2) {
        $image->init_1($image2->getImage_0());
    }
    public function creatImage_1($key) {
        $inputStream = $this->resourceUtil->getResourceAsStream_1($key);
        $image = \org\allbinary\image\ImageFactory::getInstance_0()->createImageFromInputStream_1($inputStream);
        $image->setName_1($key);
        return $image;
    }
    public function get_3($caller, $width, $height) {
        $foundIndex = $this->getIndexWH_2($width, $height);
        $image = $this->getFromAvailable_3($foundIndex, $width, $height);
        if ((\JR::same($image, \javax\microedition\lcdui\NullImage::$NULL_IMAGE))) {
            $this->volume = \JR::arith('PLUS', $this->volume, \JR::i32($width * $height));
            if (($this->volume > 32000)) {
                $this->tsUtil->gc_0();
                $this->volume = 0;
            }
            $image = $this->createImage_3($caller, $width, $height);
            if (($this->nextIndex > \JR::i32(\count($this->widths) - 1))) {
                if (($foundIndex == -1)) {
                    $foundIndex = $this->nextIndex;
                    $this->widths[$this->nextIndex] = $width;
                    $this->heights[$this->nextIndex] = $height;
                    $this->nextIndex = ($this->nextIndex + 1);
                }
                $this->listOfList[$foundIndex]->add_1($image);
            }
        }
        return $image;
    }
    public function getWithKey_1($key) {
        $image = $this->getImage_1($key);
        if ((\JR::same($image, \javax\microedition\lcdui\NullImage::$NULL_IMAGE))) {
            $inputStream = null;
            try {
                $image = $this->createImageFromInputStream_2($key, $inputStream);
            } catch (\Throwable $jxN98966) {
                $jcN98966 = \JR::caught($jxN98966);
                if (($jcN98966 instanceof \java\lang\Exception)) {
                    $e = $jcN98966;
                $this->logUtil->put_4('Exception: Trying Again After GC', $this, $this->commonStrings->GET, $e);
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('InputStream: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($inputStream))->toString_0(), $this, $this->commonStrings->GET);
                $this->tsUtil->gc_0();
                $this->tsUtil->gc_0();
                $this->logUtil->putF_3(\org\allbinary\system\Memory::getInfo_0(), $this, $this->commonStrings->GET);
                \java\lang\Thread::sleep_1(100);
                $image = $this->createImageFromInputStream_2($key, $inputStream);
                } else {
                    throw $jxN98966;
                }
            }
            $this->hashtable->put_2($key, $image);
        }
        return $image;
    }
    public function getIndex_1($key) {
        $gdResources = \org\allbinary\game\gd\resource\GDResources::getInstance_0();
        $resourceStringArray = $gdResources->resourceStringArray;
        $size = \count($resourceStringArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            if (($resourceStringArray[$index] === $key)) {
                return $index;
            }
        }
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('unable to find key: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($key))->toString_0(), $this, $this->commonStrings->RUN);
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function createImageFromInputStream_2($key, $inputStream) {
        $gdLazyResources = \org\allbinary\game\gd\resource\GDLazyResources::getInstance_0();
        $resourceStringArray = $gdLazyResources->requiredResourcesBeforeLoadingArray;
        $size = \count($resourceStringArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            if (($key === $resourceStringArray[$index])) {
                return $this->creatImage_1($key);
            }
        }
        $this->runTask_0();
        $index = $this->getIndex_1($key);
        $width = $gdLazyResources->imageResourceWidthArray[$index];
        $height = $gdLazyResources->imageResourceHeightArray[$index];
        $image = $this->createImageLater_3($key, $width, $height);
        {
            $this->loadList->add_1($image);
        }
        return $image;
    }
    public function createImageLater_3($key, $width, $height) {
        return \javax\microedition\lcdui\Image::createImageLater_3($key, $width, $height);
    }
    public function getAssociated_1($lazyImageRotationAnimation) {
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        {
            $lazyImageRotationAnimation2 = null;
            $size = $this->loadAfterList->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $lazyImageRotationAnimation2 = $this->loadAfterList->get_1($index);
                if (($lazyImageRotationAnimation2->instanceId == $lazyImageRotationAnimation->instanceId)) {
                    $list->add_1($lazyImageRotationAnimation2);
                }
            }
            $size2 = $list->size_0();
            $index = 0;
            for (; ($index < $size2); $index = \JR::i32($index + 1)) {
                $this->loadAfterList->remove_1($list->get_1($index));
            }
        }
        return $list;
    }
    public function add_1($lazyImageRotationAnimation) {
        {
            $this->loadAfterList->add_1($lazyImageRotationAnimation);
        }
    }
    public function insertFirst_1($lazyImageRotationAnimation) {
        if ($this->loadNowList->contains_1($lazyImageRotationAnimation)) {
        } else {
            {
                $this->loadNowList->add_1($lazyImageRotationAnimation);
                $this->loadAfterList->remove_1($lazyImageRotationAnimation);
            }
        }
        $this->runTask_0();
    }
    public function progressEnded_0() {
        $this->progressEnded = true;
    }
    public function runTask_0() {
        $this->processor->process_0();
    }
    public function initProgress_0() {
        if ($this->firstTime) {
            $this->firstTime = false;
        }
    }
    public function isLazy_0() {
        return true;
    }
}

class ImageCache_NotHTMLProcessor extends \org\allbinary\canvas\Processor {
    public $jouter = null;
    public static $jci_ImageCache_NotHTMLProcessor = false;

    public static function jclinit() {
        if (self::$jci_ImageCache_NotHTMLProcessor) {
            return;
        }
        self::$jci_ImageCache_NotHTMLProcessor = true;
    }

    public function initFields_ImageCache_NotHTMLProcessor() {
        return $this;
    }

    public function jinit_ImageCache_NotHTMLProcessor_0($jouter) {
        $this->jouter = $jouter;
        $this->jinit_Processor_0();
        $this->initFields_ImageCache_NotHTMLProcessor();
        return $this;
    }
        public function process_0() {
            $this->jouter->concurrentImageLoadingProcessor->runTask_0();
        }
}

class ImageCache_NotHTMLEndProcessor extends \org\allbinary\canvas\Processor {
    public $jouter = null;
    public static $jci_ImageCache_NotHTMLEndProcessor = false;

    public static function jclinit() {
        if (self::$jci_ImageCache_NotHTMLEndProcessor) {
            return;
        }
        self::$jci_ImageCache_NotHTMLEndProcessor = true;
    }

    public function initFields_ImageCache_NotHTMLEndProcessor() {
        return $this;
    }

    public function jinit_ImageCache_NotHTMLEndProcessor_0($jouter) {
        $this->jouter = $jouter;
        $this->jinit_Processor_0();
        $this->initFields_ImageCache_NotHTMLEndProcessor();
        return $this;
    }
        public function process_0() {
            $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
            $progressCanvas->endIfPaintedSinceStart_0();
        }
}

class ImageCache_HTMLEndProcessor extends \org\allbinary\canvas\Processor {
    public $jouter = null;
    public static $jci_ImageCache_HTMLEndProcessor = false;

    public static function jclinit() {
        if (self::$jci_ImageCache_HTMLEndProcessor) {
            return;
        }
        self::$jci_ImageCache_HTMLEndProcessor = true;
    }

    public function initFields_ImageCache_HTMLEndProcessor() {
        return $this;
    }

    public function jinit_ImageCache_HTMLEndProcessor_0($jouter) {
        $this->jouter = $jouter;
        $this->jinit_Processor_0();
        $this->initFields_ImageCache_HTMLEndProcessor();
        return $this;
    }
        public function process_0() {
            $size = $this->jouter->gdResources->currentLayoutRequiredTotal;
            if (($size == 0)) {
                $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
                $progressCanvas->endIfPaintedSinceStart_0();
            } else if (($this->jouter->totalLoaded > \JR::idiv($size, 12))) {
                $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
                $progressCanvas->endIfPaintedSinceStart_0();
                $this->jouter->endProcessor = (new \org\allbinary\image\ImageCache_NotHTMLEndProcessor())->jinit_ImageCache_NotHTMLEndProcessor_0($this->jouter);
            }
        }
}

class ImageCache_FirstProcessor extends \org\allbinary\canvas\Processor {
    public $jouter = null;
    public static $jci_ImageCache_FirstProcessor = false;

    public static function jclinit() {
        if (self::$jci_ImageCache_FirstProcessor) {
            return;
        }
        self::$jci_ImageCache_FirstProcessor = true;
    }

    public function initFields_ImageCache_FirstProcessor() {
        return $this;
    }

    public function jinit_ImageCache_FirstProcessor_0($jouter) {
        $this->jouter = $jouter;
        $this->jinit_Processor_0();
        $this->initFields_ImageCache_FirstProcessor();
        return $this;
    }
        public function process_0() {
            $this->jouter->firstProcess_0();
        }
}

\org\allbinary\image\ImageCache::jclinit();
\org\allbinary\image\ImageCache_NotHTMLProcessor::jclinit();
\org\allbinary\image\ImageCache_NotHTMLEndProcessor::jclinit();
\org\allbinary\image\ImageCache_HTMLEndProcessor::jclinit();
\org\allbinary\image\ImageCache_FirstProcessor::jclinit();

