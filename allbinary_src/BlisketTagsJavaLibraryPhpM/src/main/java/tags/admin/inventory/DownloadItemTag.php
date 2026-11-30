<?php
// Generated Code Do Not Modify
namespace tags\admin\inventory;

class DownloadItemTag extends \tags\StoreValidationTransformTag {
    public static $jci_DownloadItemTag = false;

    public static function jclinit() {
        if (self::$jci_DownloadItemTag) {
            return;
        }
        self::$jci_DownloadItemTag = true;
    }

    public function initFields_DownloadItemTag() {
        return $this;
    }
    public function jinit_DownloadItemTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_DownloadItemTag();
        return $this;
    }
    public function doStartTag_0() {
        try {
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->INSERT) == 0)) {
                    $this->setName_1('Add Inventory Item Validation View');
                    $this->setObjectFile_1('views.admin.inventory.download.AddFileValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DELETE) == 0)) {
                    $this->setName_1('Delete Inventory Item Validation View');
                    $this->setObjectFile_1('views.admin.inventory.download.DeleteFileValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$EDIT) == 0)) {
                    $this->setName_1('Edit Inventory Item Validation View');
                    $this->setObjectFile_1('views.admin.inventory.download.EditValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$NEW) == 0)) {
                    $this->setName_1('New Inventory Item Validation View');
                    $this->setObjectFile_1('views.admin.inventory.download.NewValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->UPDATE) == 0)) {
                    $this->setName_1('Update Inventory Item Validation View');
                    $this->setObjectFile_1('views.admin.inventory.download.UpdateFileValidationView');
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

\tags\admin\inventory\DownloadItemTag::jclinit();

