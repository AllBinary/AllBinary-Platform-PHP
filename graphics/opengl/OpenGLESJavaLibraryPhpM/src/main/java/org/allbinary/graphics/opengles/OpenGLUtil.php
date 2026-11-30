<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OpenGLUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $renderStrings = null;
    public $canvasStrings = null;
    public $displayInfoSingleton = null;
    public $preResourceImageUtil = null;
    public $lockObject = null;
    public $anyType = null;
    public $list = null;
    public $runnableList = null;
    public $created = false;
    public $surfaceCreatedAndInitialized = false;
    public static $jci_OpenGLUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLUtil) {
            return;
        }
        self::$jci_OpenGLUtil = true;
        self::$instance = (new \org\allbinary\graphics\opengles\OpenGLUtil())->jinit_OpenGLUtil_0();
    }

    public function initFields_OpenGLUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->renderStrings = \org\allbinary\graphics\opengles\renderer\RendererStrings::getInstance_0();
        $this->canvasStrings = \org\allbinary\graphics\displayable\CanvasStrings::getInstance_0();
        $this->displayInfoSingleton = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->preResourceImageUtil = \org\allbinary\image\PreResourceImageUtil::getInstance_0();
        $this->lockObject = (new \org\allbinary\thread\SynchObject())->jinit_SynchObject_0();
        $this->anyType = (new \org\allbinary\thread\SynchObject())->jinit_SynchObject_0();
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->runnableList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->created = false;
        $this->surfaceCreatedAndInitialized = false;
        return $this;
    }

    public function jinit_OpenGLUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function onSurfaceCreated_1($gl) {
        try {
            if ((!$this->created)) {
                $this->created = true;
                \org\allbinary\logic\communication\log\PreLogUtil::put_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL) . \JR::s(\org\allbinary\graphics\opengles\OpenGLCapabilities::getInstance_0()->toString_0())), $this, $this->renderStrings->ON_SURFACE_CREATED);
            }
        } catch (\Throwable $jxN87236) {
            $jcN87236 = \JR::caught($jxN87236);
            if (($jcN87236 instanceof \java\lang\Exception)) {
                $e = $jcN87236;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->renderStrings->ON_SURFACE_CREATED, $e);
            } else {
                throw $jxN87236;
            }
        }
    }
    public function onSurfaceCreated_2($gl, $loadTextures) {
        try {
            $loadTextures->load_1($gl);
            \org\allbinary\graphics\opengles\OpenGLLogUtil::getInstance_0()->logError_1($gl);
        } catch (\Throwable $jxN87555) {
            $jcN87555 = \JR::caught($jxN87555);
            if (($jcN87555 instanceof \java\lang\Exception)) {
                $e = $jcN87555;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->renderStrings->ON_SURFACE_CREATED, $e);
            } else {
                throw $jxN87555;
            }
        }
    }
    public function onSurfaceChanged_2($gl, $graphics) {
        if ((!$this->surfaceCreatedAndInitialized)) {
            $graphics->init_0();
            $this->surfaceCreatedAndInitialized = true;
        }
        $graphics->update_0();
        $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
        $progressCanvas->update_1($graphics);
        (\org\allbinary\image\opengles\OpenGLImageCacheFactory::getInstance_0())->update_1($gl);
        $this->processRunnables_0();
        $this->set_1($gl);
    }
    public function addImage_1($image) {
        $encapsulateImage = $this->preResourceImageUtil->encapsulate_1($image);
        if (($encapsulateImage !== $image)) {
            {
                $this->list->add_1($encapsulateImage);
            }
            return $encapsulateImage;
        }
        return $image;
    }
    public function clear_0() {
        {
            $this->list->clear_0();
        }
    }
    public function addRunnable_1($runnable) {
        {
            if ((!$this->runnableList->contains_1($runnable))) {
                $this->runnableList->add_1($runnable);
                $this->displayInfoSingleton->add_1($this->canvasStrings->SCALED_IMAGES);
            }
        }
    }
    public function processRunnables_0() {
        {
            $runnable = null;
            $size = $this->runnableList->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $runnable = $this->runnableList->get_1($index);
                $runnable->run_0();
            }
            $this->runnableList->clear_0();
        }
    }
    public function set_1($gl) {
        $size = $this->list->size_0();
        $image = null;
        $index2 = 0;
        for (; ($index2 < $size); $index2 = \JR::i32($index2 + 1)) {
            $image = $this->list->get_1($index2);
            $image->set_1($gl);
        }
    }
}

\org\allbinary\graphics\opengles\OpenGLUtil::jclinit();

