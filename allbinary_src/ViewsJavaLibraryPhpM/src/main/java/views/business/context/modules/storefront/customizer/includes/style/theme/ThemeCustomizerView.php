<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\style\theme;

class ThemeCustomizerView extends \views\business\context\modules\storefront\HttpStoreComponentView {
    public $logUtil = null;
    public $validationInterface = null;
    public static $jci_ThemeCustomizerView = false;

    public static function jclinit() {
        if (self::$jci_ThemeCustomizerView) {
            return;
        }
        self::$jci_ThemeCustomizerView = true;
    }

    public function initFields_ThemeCustomizerView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ThemeCustomizerView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_ThemeCustomizerView();
        return $this;
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this->validationInterface);
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN69793) {
            $jcN69793 = \JR::caught($jxN69793);
            if (($jcN69793 instanceof \java\lang\Exception)) {
                $e = $jcN69793;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN69793;
            }
        }
    }
}

\views\business\context\modules\storefront\customizer\includes\style\theme\ThemeCustomizerView::jclinit();

