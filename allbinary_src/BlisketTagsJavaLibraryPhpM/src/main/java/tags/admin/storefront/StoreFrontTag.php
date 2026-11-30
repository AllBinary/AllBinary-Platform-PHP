<?php
// Generated Code Do Not Modify
namespace tags\admin\storefront;

class StoreFrontTag extends \tags\StoreValidationTransformTag {
    public static $jci_StoreFrontTag = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontTag) {
            return;
        }
        self::$jci_StoreFrontTag = true;
    }

    public function initFields_StoreFrontTag() {
        return $this;
    }
    public function jinit_StoreFrontTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_StoreFrontTag();
        return $this;
    }
    public function doStartTag_0() {
        try {
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->INSERT) == 0)) {
                    $this->setName_1('Add Validation StoreFront View');
                    $this->setObjectFile_1('views.admin.storefront.AddValidationStoreFrontView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('View not implemented'));
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$EDIT) == 0)) {
                    $this->setName_1('Edit Validation StoreFront View');
                    $this->setObjectFile_1('views.admin.storefront.EditValidationStoreFrontView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->UPDATE) == 0)) {
                    $this->setName_1('Update Validation StoreFront View');
                    $this->setObjectFile_1('views.admin.storefront.UpdateValidationStoreFrontView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DELETE) == 0)) {
                    $this->setName_1('Delete Validation StoreFront View');
                    $this->setObjectFile_1('views.admin.storefront.DeleteValidationStoreFrontView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$BACKUP) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('View not implemented'));
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$RESTORE) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('View not implemented'));
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DROP) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('View not implemented'));
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->CREATE) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('View not implemented'));
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN67438) {
            $jcN67438 = \JR::caught($jxN67438);
            if (($jcN67438 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN67438;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN67438 instanceof \java\lang\Exception)) {
                $e = $jcN67438;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67438;
            }
        }
    }
}

\tags\admin\storefront\StoreFrontTag::jclinit();

