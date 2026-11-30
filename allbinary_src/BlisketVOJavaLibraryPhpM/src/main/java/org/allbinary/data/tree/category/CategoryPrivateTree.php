<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\category;

class CategoryPrivateTree extends \java\lang\Object_ {
    public $logUtil = null;
    public $categoryFactoryInterface = null;
    public static $jci_CategoryPrivateTree = false;

    public static function jclinit() {
        if (self::$jci_CategoryPrivateTree) {
            return;
        }
        self::$jci_CategoryPrivateTree = true;
    }

    public function initFields_CategoryPrivateTree() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CategoryPrivateTree_1($categoryFactoryInterface) {
        $this->jinit_Object_0();
        $this->initFields_CategoryPrivateTree();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->START, $this, 'CategoryPrivateTree(CategoryFactoryInterface categoryFactoryInterface)');
        }
        $this->categoryFactoryInterface = $categoryFactoryInterface;
        return $this;
    }
    public function save_1($categoryInterface) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
            $this->logUtil->putF_3(('Saving Category File: ' . \JR::str($categoryInterface->getFilePath_0())), $this, 'save()');
        }
        $document = (new \org\allbinary\business\category\CategoryComponent())->jinit_CategoryComponent_1($categoryInterface)->toXmlDoc_0();
        $cryptFileWriter = (new \org\allbinary\logic\control\crypt\file\CryptFileWriter())->jinit_CryptFileWriter_2(\org\allbinary\business\category\CategoryData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\business\category\CategoryData::getInstance_0()->ENCRYPTED_EXTENSION);
        $cryptFileWriter->write_2($categoryInterface->getFilePath_0(), $document);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
            $this->logUtil->putF_3('end', $this, 'save()');
        }
    }
    public function delete_1($categoryInterface) {
        if ($categoryInterface->isLeaf_0()) {
            $categoryFile = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($categoryInterface->getFilePath_0());
            if ($categoryFile->delete_0()) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3(('Removed: ' . \JR::str($categoryInterface->getFilePath_0())), $this, 'delete(CategoryInterface)');
                }
            }
        } else {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3('Not a leaf unable to remove', $this, 'delete(CategoryInterface)');
            }
        }
    }
}

\org\allbinary\data\tree\category\CategoryPrivateTree::jclinit();

