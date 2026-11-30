<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\category;

class CategoryLoader extends \org\allbinary\data\tree\category\CategoryModifierTree implements \org\allbinary\data\tree\category\CategoryLoaderInterface {
    public $logUtil = null;
    public static $jci_CategoryLoader = false;

    public static function jclinit() {
        if (self::$jci_CategoryLoader) {
            return;
        }
        self::$jci_CategoryLoader = true;
    }

    public function initFields_CategoryLoader() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CategoryLoader_1($categoryFactoryInterface) {
        $this->jinit_CategoryModifierTree_1($categoryFactoryInterface);
        $this->initFields_CategoryLoader();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'CategoryLoader(CategoryFactoryInterface categoryFactoryInterface)');
        }
        return $this;
    }
    public function getDoc_1($categoryInterface) {
        try {
            if (($categoryInterface->getProperties_0()->getPath_1($categoryInterface->getHierarchy_0()) !== null)) {
                if (($categoryInterface->getHierarchy_0()->getLevel_0() == 1)) {
                    $rootAbFile = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($categoryInterface->getRootFilePath_0());
                    if ((!$rootAbFile->isDirectory_0())) {
                        $rootAbFile->mkdirs_0();
                        if ((!$rootAbFile->isDirectory_0())) {
                            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Could Not Create Directory'));
                        }
                        $this->save_1($categoryInterface);
                    }
                }
                $fileAbPath = $categoryInterface->getFilePath_0();
                $cryptFileReader = (new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2(\org\allbinary\business\category\CategoryData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\business\category\CategoryData::getInstance_0()->ENCRYPTED_EXTENSION);
                $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($cryptFileReader->get_1($fileAbPath));
                return $document;
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Null Category'));
            }
        } catch (\Throwable $jxN71820) {
            $jcN71820 = \JR::caught($jxN71820);
            if (($jcN71820 instanceof \java\lang\Exception)) {
                $e = $jcN71820;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                try {
                    $categoryInterface->log_0();
                } catch (\Throwable $jxN72452) {
                    $jcN72452 = \JR::caught($jxN72452);
                    if (($jcN72452 instanceof \java\lang\Exception)) {
                        $e2 = $jcN72452;
                    $this->logUtil->put_4('Could Not Log Category', $this, 'getDoc', $e);
                    } else {
                        throw $jxN72452;
                    }
                }
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'getDoc', $e);
            }
            return null;
            } else {
                throw $jxN71820;
            }
        }
    }
    public function get_1_CategoryInterface($categoryInterface) {
        try {
            $document = $this->getDoc_1($categoryInterface);
            $categoryNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\category\CategoryData::getInstance_0()->NAME, $document->getChildNodes_0());
            return $this->addProperties_2($categoryInterface, $categoryNode->getChildNodes_0());
        } catch (\Throwable $jxN72710) {
            $jcN72710 = \JR::caught($jxN72710);
            if (($jcN72710 instanceof \java\lang\Exception)) {
                $e = $jcN72710;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->GET, $e);
            }
            return null;
            } else {
                throw $jxN72710;
            }
        }
    }
    public function get_1_Document($document) {
        try {
            $categoryNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\category\CategoryData::getInstance_0()->NAME, $document->getChildNodes_0());
            $loadedCategoryInterface = $this->categoryFactoryInterface->getRootInstanceFromNode_1($categoryNode);
            return $this->addProperties_2($loadedCategoryInterface, $categoryNode->getChildNodes_0());
        } catch (\Throwable $jxN73132) {
            $jcN73132 = \JR::caught($jxN73132);
            if (($jcN73132 instanceof \java\lang\Exception)) {
                $e = $jcN73132;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->GET, $e);
            }
            return null;
            } else {
                throw $jxN73132;
            }
        }
    }
    public function getAll_1_CategoryInterface($categoryInterface) {
        try {
            $document = $this->getDoc_1($categoryInterface);
            return $this->getAll_1($document);
        } catch (\Throwable $jxN73562) {
            $jcN73562 = \JR::caught($jxN73562);
            if (($jcN73562 instanceof \java\lang\Exception)) {
                $e = $jcN73562;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->GET, $e);
            }
            return null;
            } else {
                throw $jxN73562;
            }
        }
    }
    public function getAll_1_Document($document) {
        try {
            $categoryNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\category\CategoryData::getInstance_0()->NAME, $document->getChildNodes_0());
            $loadedCategoryInterface = $this->categoryFactoryInterface->getRootInstanceFromNode_1($categoryNode);
            return $this->addProperties_2($loadedCategoryInterface, $categoryNode->getChildNodes_0());
        } catch (\Throwable $jxN73882) {
            $jcN73882 = \JR::caught($jxN73882);
            if (($jcN73882 instanceof \java\lang\Exception)) {
                $e = $jcN73882;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->GET, $e);
            }
            return null;
            } else {
                throw $jxN73882;
            }
        }
    }
    public function getAll_2($parentCategoryInterface, $categoryNodeList) {
        try {
            if (($categoryNodeList !== null)) {
                $index = 0;
                for (; ($index < $categoryNodeList->getLength_0()); $index = \JR::i32($index + 1)) {
                    $categoryNode = $categoryNodeList->item_1($index);
                    if ((($categoryNode !== null) && (\JV::compareTo_1($categoryNode->getNodeName_0(), \org\allbinary\business\category\CategoryData::getInstance_0()->NAME) == 0))) {
                        $categoryInterface = $this->categoryFactoryInterface->getInstance_3($parentCategoryInterface->getHierarchy_0()->getRoot_0(), $parentCategoryInterface, $categoryNode);
                        $parentCategoryInterface->addChild_1($categoryInterface);
                    }
                }
            }
            return $parentCategoryInterface;
        } catch (\Throwable $jxN74312) {
            $jcN74312 = \JR::caught($jxN74312);
            if (($jcN74312 instanceof \java\lang\Exception)) {
                $e = $jcN74312;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->GET, $e);
            }
            return null;
            } else {
                throw $jxN74312;
            }
        }
    }
    public function addProperties_2($loadedCategoryInterface, $categoryNodeList) {
        try {
            if (($categoryNodeList !== null)) {
                $index = 0;
                for (; ($index < $categoryNodeList->getLength_0()); $index = \JR::i32($index + 1)) {
                    $categoryNode = $categoryNodeList->item_1($index);
                    if ((($categoryNode !== null) && (\JV::compareTo_1($categoryNode->getNodeName_0(), \org\allbinary\business\category\CategoryData::getInstance_0()->NAME) == 0))) {
                        $categoryPropertiesInterface = (new \org\allbinary\business\category\properties\CategoryProperties())->jinit_CategoryProperties_1($categoryNode);
                        $loadedCategoryInterface->addChildProperty_1($categoryPropertiesInterface);
                    }
                }
            }
            return $loadedCategoryInterface;
        } catch (\Throwable $jxN74969) {
            $jcN74969 = \JR::caught($jxN74969);
            if (($jcN74969 instanceof \java\lang\Exception)) {
                $e = $jcN74969;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->GET, $e);
            }
            return null;
            } else {
                throw $jxN74969;
            }
        }
    }
    public function get_1($a1) {
        if (\JR::isA($a1, 'CategoryInterface')) {
            return $this->get_1_CategoryInterface($a1);
        }
        if (\JR::isA($a1, 'Document')) {
            return $this->get_1_Document($a1);
        }
        return $this->get_1_CategoryInterface($a1);
    }
    public function getAll_1($a1) {
        if (\JR::isA($a1, 'CategoryInterface')) {
            return $this->getAll_1_CategoryInterface($a1);
        }
        if (\JR::isA($a1, 'Document')) {
            return $this->getAll_1_Document($a1);
        }
        return $this->getAll_1_CategoryInterface($a1);
    }
}

\org\allbinary\data\tree\category\CategoryLoader::jclinit();

