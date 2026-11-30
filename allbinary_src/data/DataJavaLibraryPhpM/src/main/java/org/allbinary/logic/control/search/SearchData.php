<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\search;

class SearchData extends \java\lang\Object_ {
    public static $jci_SearchData = false;
    public static $TOTAL_NUMBER_PAGES = 'SEARCHDATA_TOTALNUMBEROFPAGES';
    public static $TOTAL_NUMBER_ITEMS_ON_THIS_PAGE = 'SEARCHDATA_TOTALNUMBEROFITEMSONTHISPAGE';
    public static $TOTAL_NUMBER_ITEMS = 'SEARCHDATA_TOTALNUMBEROFITEMS';
    public static $DEFAULT_PAGE_LENGTH = 10;
    public static $GENERATESTATICPAGES = 'Generate Static Pages';
    public static $SEARCHBYSUMMARY = 'Search By Summary';
    public static $SEARCHBYDESCRIPTION = 'Search By Description';
    public static $SEARCHBYCATEGORY = 'Search By Category';
    public static $SEARCHCATEGORIES = 'Search Categories';
    public static $FILENAME = 'SEARCHDATA_BASEFILENAME';
    public static $COLUMNNAME = 'COLUMN_NAME';
    public static $COLUMNVALUE = 'COLUMN_VALUE';
    public static $PARAMS = 'SEARCHDATA_PARAMS';
    public static $LENGTH = 'SEARCHDATA_LENGTH';
    public static $ORDER = 'SEARCHDATA_ORDER';
    public static $PAGE = 'SEARCHDATA_PAGE';
    public static $FIELDS = 'SEARCHDATA_FIELDS';
    public static $FIELD = 'SEARCHDATA_FIELD';
    public static $SORTBY = 'SEARCHDATA_SORTBY';
    public static $TYPE = 'SEARCHDATA_TYPE';
    public static $PAGE_INFO = 'pageInfo';
    public static $SEARCH = 'search';
    public static $MAKEPUBLIC = 'Make Public';

    public static function jclinit() {
        if (self::$jci_SearchData) {
            return;
        }
        self::$jci_SearchData = true;
    }

    public function initFields_SearchData() {
        return $this;
    }
    public function jinit_SearchData_0() {
        $this->jinit_Object_0();
        $this->initFields_SearchData();
        return $this;
    }
}

\org\allbinary\logic\control\search\SearchData::jclinit();

