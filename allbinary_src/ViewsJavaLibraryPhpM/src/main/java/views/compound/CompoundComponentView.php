<?php
// Generated Code Do Not Modify
namespace views\compound;

class CompoundComponentView extends \views\business\context\modules\storefront\HttpStoreComponentView {
    public $logUtil = null;
    public static $jci_CompoundComponentView = false;

    public static function jclinit() {
        if (self::$jci_CompoundComponentView) {
            return;
        }
        self::$jci_CompoundComponentView = true;
    }

    public function initFields_CompoundComponentView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CompoundComponentView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_CompoundComponentView();
        return $this;
    }
    public function view_0() {
        try {
            $success = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($this->getDoc_0());
            $result = (new \views\compound\CompoundTransform())->jinit_CompoundTransform_1($this->getTransformInfoInterface_0())->translate_1($success);
            return $result;
        } catch (\Throwable $jxN70037) {
            $jcN70037 = \JR::caught($jxN70037);
            if (($jcN70037 instanceof \java\lang\Exception)) {
                $e = $jcN70037;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70037;
            }
        }
    }
}

\views\compound\CompoundComponentView::jclinit();

