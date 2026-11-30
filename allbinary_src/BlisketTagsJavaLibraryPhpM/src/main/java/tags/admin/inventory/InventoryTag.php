<?php
// Generated Code Do Not Modify
namespace tags\admin\inventory;

class InventoryTag extends \tags\StoreValidationTransformTag {
    public static $jci_InventoryTag = false;

    public static function jclinit() {
        if (self::$jci_InventoryTag) {
            return;
        }
        self::$jci_InventoryTag = true;
    }

    public function initFields_InventoryTag() {
        return $this;
    }
    public function jinit_InventoryTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_InventoryTag();
        return $this;
    }
    public function doStartTag_0() {
        try {
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->INSERT) == 0)) {
                    $this->setName_1('Add Inventory Item Validation View');
                    $this->setObjectFile_1('views.admin.inventory.AddFileValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DELETE) == 0)) {
                    $this->setName_1('Delete Inventory Item Validation View');
                    $this->setObjectFile_1('views.admin.inventory.DeleteFileValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$EDIT) == 0)) {
                    $this->setName_1('Edit Inventory Item Validation View');
                    $this->setObjectFile_1('views.admin.inventory.EditValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$NEW) == 0)) {
                    $this->setName_1('New Inventory Item Validation View');
                    $this->setObjectFile_1('views.admin.inventory.NewValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->UPDATE) == 0)) {
                    $this->setName_1('Update Inventory Item Validation View');
                    $this->setObjectFile_1('views.admin.inventory.UpdateFileValidationView');
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN67721) {
            $jcN67721 = \JR::caught($jxN67721);
            if (($jcN67721 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN67721;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN67721 instanceof \java\lang\Exception)) {
                $e = $jcN67721;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67721;
            }
        }
    }
}

\tags\admin\inventory\InventoryTag::jclinit();

