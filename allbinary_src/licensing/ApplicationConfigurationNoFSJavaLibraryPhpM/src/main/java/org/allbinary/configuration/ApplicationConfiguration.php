<?php
// Generated Code Do Not Modify
namespace org\allbinary\configuration;

class ApplicationConfiguration extends \java\lang\Object_ {
    public $logUtil = null;
    public $fullscreen = false;
    public $showTitleBar = false;
    public $progressBarView = false;
    public static $jci_ApplicationConfiguration = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ApplicationConfiguration) {
            return;
        }
        self::$jci_ApplicationConfiguration = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_ApplicationConfiguration() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->fullscreen = true;
        $this->showTitleBar = false;
        $this->progressBarView = false;
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\configuration\ApplicationConfiguration())->jinit_ApplicationConfiguration_0();
        }
        return self::$instance;
    }
    public function jinit_ApplicationConfiguration_0() {
        $this->jinit_Object_0();
        $this->initFields_ApplicationConfiguration();
        try {
            $this->read_0();
        } catch (\Throwable $jxN68724) {
            $jcN68724 = \JR::caught($jxN68724);
            if (($jcN68724 instanceof \java\lang\Exception)) {
                $e = $jcN68724;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN68724;
            }
        }
        return $this;
    }
    public function read_0() {
        $this->setFullscreen_1(true);
        $this->setProgressBarView_1(false);
        $this->setShowTitleBar_1(false);
        $this->logUtil->putF_3(('Read Configuration: ' . \JR::s($this->toString_0())), $this, 'read');
    }
    public function write_0() {
    }
    public function update_1($gameFeature) {
        if ((\JR::same($gameFeature, \org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0()->FULL_SCREEN))) {
            $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
            if ($features->isFeature_1($gameFeature)) {
                if ((!$this->isFullscreen_0())) {
                    $this->setFullscreen_1(true);
                    $this->write_0();
                }
            } else {
                if ($this->isFullscreen_0()) {
                    $this->setFullscreen_1(false);
                    $this->write_0();
                }
            }
        }
    }
    public function setFullscreen_1($fullscreen) {
        $this->fullscreen = $fullscreen;
    }
    public function isFullscreen_0() {
        return $this->fullscreen;
    }
    public function setShowTitleBar_1($showTitleBar) {
        $this->showTitleBar = $showTitleBar;
    }
    public function isShowTitleBar_0() {
        return $this->showTitleBar;
    }
    public function setProgressBarView_1($progressBarView) {
        $this->progressBarView = $progressBarView;
    }
    public function isProgressBarView_0() {
        return $this->progressBarView;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('isFullscreen: ');
        $stringBuffer->appendboolean_1($this->isFullscreen_0());
        $stringBuffer->append_1(' isProgressBarView: ');
        $stringBuffer->appendboolean_1($this->isProgressBarView_0());
        $stringBuffer->append_1(' isShowTitleBar: ');
        $stringBuffer->appendboolean_1($this->isShowTitleBar_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\configuration\ApplicationConfiguration::jclinit();

