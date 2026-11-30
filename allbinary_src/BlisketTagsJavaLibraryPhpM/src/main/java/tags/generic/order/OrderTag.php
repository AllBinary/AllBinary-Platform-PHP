<?php
// Generated Code Do Not Modify
namespace tags\generic\order;

class OrderTag extends \tags\StoreValidationTransformTag {
    public static $jci_OrderTag = false;

    public static function jclinit() {
        if (self::$jci_OrderTag) {
            return;
        }
        self::$jci_OrderTag = true;
    }

    public function initFields_OrderTag() {
        return $this;
    }
    public function jinit_OrderTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_OrderTag();
        return $this;
    }
    public function doStartTag_0() {
        try {
            $this->setName_1('Basic Order View');
            $this->setObjectFile_1('views.generic.order.ValidationView');
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN67428) {
            $jcN67428 = \JR::caught($jxN67428);
            if (($jcN67428 instanceof \java\lang\Exception)) {
                $e = $jcN67428;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67428;
            }
        }
    }
}

\tags\generic\order\OrderTag::jclinit();

