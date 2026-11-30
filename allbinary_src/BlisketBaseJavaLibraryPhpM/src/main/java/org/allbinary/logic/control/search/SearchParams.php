<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\search;

class SearchParams extends \java\lang\Object_ {
    public $columnsAndSearchValues = null;
    public $order = null;
    public $sortBy = null;
    public $listLength = null;
    public $startPage = null;
    public $endPage = null;
    public static $jci_SearchParams = false;

    public static function jclinit() {
        if (self::$jci_SearchParams) {
            return;
        }
        self::$jci_SearchParams = true;
    }

    public function initFields_SearchParams() {
        return $this;
    }
    public function jinit_SearchParams_1($request) {
        $this->jinit_Object_0();
        $this->initFields_SearchParams();
        $this->columnsAndSearchValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $this->setLength_1($request->getParameter_1(\org\allbinary\logic\control\search\SearchData::$LENGTH));
        $this->setOrder_1($request->getParameter_1(\org\allbinary\logic\control\search\SearchData::$ORDER));
        $page = $request->getParameter_1(\org\allbinary\logic\control\search\SearchData::$PAGE);
        $this->setStartPage_1($page);
        $this->setEndPage_1($page);
        $this->setSortBy_1($request->getParameter_1(\org\allbinary\logic\control\search\SearchData::$SORTBY));
        $index = 0;
        $columnName = $request->getParameter_1((\JR::s(\org\allbinary\logic\control\search\SearchData::$COLUMNNAME) . '[0]'));
        $columnValue = $request->getParameter_1((\JR::s(\org\allbinary\logic\control\search\SearchData::$COLUMNVALUE) . '[0]'));
        while (($columnName !== null)) {
            $this->add_2($columnName, $columnValue);
            $index = \JR::i32($index + 1);
            $columnName = $request->getParameter_1((((\JR::s(\org\allbinary\logic\control\search\SearchData::$COLUMNNAME) . '[') . ($index)) . ']'));
            $columnValue = $request->getParameter_1((((\JR::s(\org\allbinary\logic\control\search\SearchData::$COLUMNVALUE) . '[') . ($index)) . ']'));
        }
        return $this;
    }
    public function add_2($column, $value) {
        $this->columnsAndSearchValues->put_2($column, $value);
    }
    public function setOrder_1($value) {
        $this->order = $value;
    }
    public function setSortBy_1($value) {
        $this->sortBy = $value;
    }
    public function setLength_1($value) {
        $this->listLength = $value;
    }
    public function setStartPage_1($value) {
        $this->startPage = $value;
    }
    public function setEndPage_1($value) {
        $this->endPage = $value;
    }
    public function get_0() {
        return $this->columnsAndSearchValues;
    }
    public function getOrder_0() {
        return $this->order;
    }
    public function getSortBy_0() {
        return $this->sortBy;
    }
    public function getLength_0() {
        return $this->listLength;
    }
    public function getLengthInt_0() {
        if (($this->listLength !== null)) {
            return \JR::box('Integer', $this->listLength);
        } else {
            return \JR::box('Integer', 0);
        }
    }
    public function getStartPage_0() {
        return $this->startPage;
    }
    public function getEndPage_0() {
        return $this->endPage;
    }
    public function getStartPageInt_0() {
        if (($this->startPage !== null)) {
            return \JR::box('Integer', $this->startPage);
        } else {
            return \JR::box('Integer', 0);
        }
    }
    public function getEndPageInt_0() {
        if (($this->endPage !== null)) {
            return \JR::box('Integer', $this->endPage);
        } else {
            return \JR::box('Integer', 0);
        }
    }
    public function getParamsNode_1($document) {
        $paramsNode = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\control\search\SearchData::$PARAMS, \org\allbinary\logic\control\search\SearchData::$PARAMS);
        $paramsNode->appendChild_1($this->getFieldsNode_1($document));
        $paramsNode->appendChild_1($this->getOrderNode_1($document));
        $paramsNode->appendChild_1($this->getSortByNode_1($document));
        $paramsNode->appendChild_1($this->getLengthNode_1($document));
        return $paramsNode;
    }
    public function getFieldsNode_1($document) {
        $fieldsNode = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\control\search\SearchData::$FIELDS, \JN::toString_0(\JR::box('Integer', $this->columnsAndSearchValues->size_0())));
        $set = $this->columnsAndSearchValues->keySet_0();
        $searchValueArray = $set->toArray_0();
        $size = \count($searchValueArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $key = $searchValueArray[$index];
            $searchValue = $this->columnsAndSearchValues->get_1($key);
            $fieldsNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_4($document, \org\allbinary\logic\control\search\SearchData::$FIELD, $key, \org\allbinary\data\tree\dom\ToDomHelper::convertNull_1($searchValue)));
        }
        return $fieldsNode;
    }
    public function getOrderNode_1($document) {
        return \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\control\search\SearchData::$ORDER, \org\allbinary\data\tree\dom\ToDomHelper::convertNull_1($this->getOrder_0()));
    }
    public function getSortByNode_1($document) {
        return \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\control\search\SearchData::$SORTBY, \org\allbinary\data\tree\dom\ToDomHelper::convertNull_1($this->getSortBy_0()));
    }
    public function getLengthNode_1($document) {
        return \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\control\search\SearchData::$LENGTH, \org\allbinary\data\tree\dom\ToDomHelper::convertNull_1($this->getLength_0()));
    }
}

\org\allbinary\logic\control\search\SearchParams::jclinit();

