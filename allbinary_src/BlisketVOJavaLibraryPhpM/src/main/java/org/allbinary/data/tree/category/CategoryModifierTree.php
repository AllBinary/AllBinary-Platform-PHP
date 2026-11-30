<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\category;

class CategoryModifierTree extends \org\allbinary\data\tree\category\CategoryPrivateTree implements \org\allbinary\data\tree\category\CategoryModifierTreeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $directory = null;
    public static $jci_CategoryModifierTree = false;

    public static function jclinit() {
        if (self::$jci_CategoryModifierTree) {
            return;
        }
        self::$jci_CategoryModifierTree = true;
    }

    public function initFields_CategoryModifierTree() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->directory = \org\allbinary\logic\io\file\directory\Directory::getInstance_0();
        return $this;
    }
    public function jinit_CategoryModifierTree_1($categoryFactoryInterface) {
        $this->jinit_CategoryPrivateTree_1($categoryFactoryInterface);
        $this->initFields_CategoryModifierTree();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'CategoryModifierTree(CategoryFactoryInterface categoryFactoryInterface)');
        }
        return $this;
    }
    public function insert_2($parentCategoryInterface, $newChildCategoryInterface) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
                $this->logUtil->putF_3('Inserting', $this, 'insert()');
            }
            if (\JV::booleanValue_0($parentCategoryInterface->isValid_0())) {
                $parentCategoryInterface->addChild_1($newChildCategoryInterface);
                $directoryToBeCreatedAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\JV::toString_0($newChildCategoryInterface->getRootFilePath_0())) . \JR::s(\JV::toString_0($newChildCategoryInterface->getPath_0()))), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
                $this->directory->create_1($directoryToBeCreatedAbPath);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
                    $this->logUtil->putF_3('Saving', $this, 'insert()');
                }
                $this->save_1($parentCategoryInterface);
                $this->save_1($newChildCategoryInterface);
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Will Not Add Null Category'));
            }
        } catch (\Throwable $jxN69749) {
            $jcN69749 = \JR::caught($jxN69749);
            if (($jcN69749 instanceof \java\lang\Exception)) {
                $e = $jcN69749;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'insert', $e);
            }
            } else {
                throw $jxN69749;
            }
        }
    }
    public function delete_2($parentCategoryInterface, $existingChildCategoryInterface) {
        try {
            if (\JV::booleanValue_0($parentCategoryInterface->isValid_0())) {
                $parentCategoryInterface->addChild_1($existingChildCategoryInterface);
                $directoryToBeDeletedAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\JV::toString_0($existingChildCategoryInterface->getRootFilePath_0())) . \JR::s(\JV::toString_0($existingChildCategoryInterface->getPath_0()))), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
                $this->delete_1($existingChildCategoryInterface);
                $parentCategoryInterface->removeChild_1($existingChildCategoryInterface);
                $this->save_1($parentCategoryInterface);
                $this->directory->remove_1($directoryToBeDeletedAbPath);
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Will Not Add Null Category'));
            }
        } catch (\Throwable $jxN70480) {
            $jcN70480 = \JR::caught($jxN70480);
            if (($jcN70480 instanceof \java\lang\Exception)) {
                $e = $jcN70480;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->delete, $e);
            }
            } else {
                throw $jxN70480;
            }
        }
    }
}

\org\allbinary\data\tree\category\CategoryModifierTree::jclinit();

