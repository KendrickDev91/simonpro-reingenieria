<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "area_tematicainfo.php" ?>
<?php include "userfn7.php" ?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php

// Create page object
$area_tematica_list = new carea_tematica_list();
$Page =& $area_tematica_list;

// Page init
$area_tematica_list->Page_Init();

// Page main
$area_tematica_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($area_tematica->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var area_tematica_list = new ew_Page("area_tematica_list");

// page properties
area_tematica_list.PageID = "list"; // page ID
area_tematica_list.FormID = "farea_tematicalist"; // form ID
var EW_PAGE_ID = area_tematica_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
area_tematica_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
area_tematica_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
area_tematica_list.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<?php } ?>
<?php if ($area_tematica->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$area_tematica_list->lTotalRecs = $area_tematica->SelectRecordCount();
	} else {
		if ($rs = $area_tematica_list->LoadRecordset())
			$area_tematica_list->lTotalRecs = $rs->RecordCount();
	}
	$area_tematica_list->lStartRec = 1;
	if ($area_tematica_list->lDisplayRecs <= 0 || ($area_tematica->Export <> "" && $area_tematica->ExportAll)) // Display all records
		$area_tematica_list->lDisplayRecs = $area_tematica_list->lTotalRecs;
	if (!($area_tematica->Export <> "" && $area_tematica->ExportAll))
		$area_tematica_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $area_tematica_list->LoadRecordset($area_tematica_list->lStartRec-1, $area_tematica_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $area_tematica->TableCaption() ?>
<?php if ($area_tematica->Export == "" && $area_tematica->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $area_tematica_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $area_tematica_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $area_tematica_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $area_tematica_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($area_tematica->Export == "" && $area_tematica->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(area_tematica_list);" style="text-decoration: none;"><img id="area_tematica_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="area_tematica_list_SearchPanel">
<form name="farea_tematicalistsrch" id="farea_tematicalistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="area_tematica">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($area_tematica->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $area_tematica_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($area_tematica->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($area_tematica->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($area_tematica->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$area_tematica_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="farea_tematicalist" id="farea_tematicalist" class="ewForm" action="" method="post">
<div id="gmp_area_tematica" class="ewGridMiddlePanel">
<?php if ($area_tematica_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $area_tematica->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$area_tematica_list->RenderListOptions();

// Render list options (header, left)
$area_tematica_list->ListOptions->Render("header", "left");
?>
<?php if ($area_tematica->ate_cod->Visible) { // ate_cod ?>
	<?php if ($area_tematica->SortUrl($area_tematica->ate_cod) == "") { ?>
		<td><?php echo $area_tematica->ate_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $area_tematica->SortUrl($area_tematica->ate_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $area_tematica->ate_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($area_tematica->ate_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($area_tematica->ate_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($area_tematica->ate_nom->Visible) { // ate_nom ?>
	<?php if ($area_tematica->SortUrl($area_tematica->ate_nom) == "") { ?>
		<td><?php echo $area_tematica->ate_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $area_tematica->SortUrl($area_tematica->ate_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $area_tematica->ate_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($area_tematica->ate_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($area_tematica->ate_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$area_tematica_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($area_tematica->ExportAll && $area_tematica->Export <> "") {
	$area_tematica_list->lStopRec = $area_tematica_list->lTotalRecs;
} else {
	$area_tematica_list->lStopRec = $area_tematica_list->lStartRec + $area_tematica_list->lDisplayRecs - 1; // Set the last record to display
}
$area_tematica_list->lRecCount = $area_tematica_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $area_tematica_list->lStartRec > 1)
		$rs->Move($area_tematica_list->lStartRec - 1);
}

// Initialize aggregate
$area_tematica->RowType = EW_ROWTYPE_AGGREGATEINIT;
$area_tematica_list->RenderRow();
$area_tematica_list->lRowCnt = 0;
while (($area_tematica->CurrentAction == "gridadd" || !$rs->EOF) &&
	$area_tematica_list->lRecCount < $area_tematica_list->lStopRec) {
	$area_tematica_list->lRecCount++;
	if (intval($area_tematica_list->lRecCount) >= intval($area_tematica_list->lStartRec)) {
		$area_tematica_list->lRowCnt++;

	// Init row class and style
	$area_tematica->CssClass = "";
	$area_tematica->CssStyle = "";
	$area_tematica->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($area_tematica->CurrentAction == "gridadd") {
		$area_tematica_list->LoadDefaultValues(); // Load default values
	} else {
		$area_tematica_list->LoadRowValues($rs); // Load row values
	}
	$area_tematica->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$area_tematica_list->RenderRow();

	// Render list options
	$area_tematica_list->RenderListOptions();
?>
	<tr<?php echo $area_tematica->RowAttributes() ?>>
<?php

// Render list options (body, left)
$area_tematica_list->ListOptions->Render("body", "left");
?>
	<?php if ($area_tematica->ate_cod->Visible) { // ate_cod ?>
		<td<?php echo $area_tematica->ate_cod->CellAttributes() ?>>
<div<?php echo $area_tematica->ate_cod->ViewAttributes() ?>><?php echo $area_tematica->ate_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($area_tematica->ate_nom->Visible) { // ate_nom ?>
		<td<?php echo $area_tematica->ate_nom->CellAttributes() ?>>
<div<?php echo $area_tematica->ate_nom->ViewAttributes() ?>><?php echo $area_tematica->ate_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$area_tematica_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($area_tematica->CurrentAction <> "gridadd")
		$rs->MoveNext();
}
?>
</tbody>
</table>
<?php } ?>
</div>
</form>
<?php

// Close recordset
if ($rs)
	$rs->Close();
?>
<?php if ($area_tematica->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($area_tematica->CurrentAction <> "gridadd" && $area_tematica->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($area_tematica_list->Pager)) $area_tematica_list->Pager = new cPrevNextPager($area_tematica_list->lStartRec, $area_tematica_list->lDisplayRecs, $area_tematica_list->lTotalRecs) ?>
<?php if ($area_tematica_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($area_tematica_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $area_tematica_list->PageUrl() ?>start=<?php echo $area_tematica_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($area_tematica_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $area_tematica_list->PageUrl() ?>start=<?php echo $area_tematica_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $area_tematica_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($area_tematica_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $area_tematica_list->PageUrl() ?>start=<?php echo $area_tematica_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($area_tematica_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $area_tematica_list->PageUrl() ?>start=<?php echo $area_tematica_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $area_tematica_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $area_tematica_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $area_tematica_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $area_tematica_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($area_tematica_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($area_tematica_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="area_tematica">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($area_tematica_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($area_tematica_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($area_tematica_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($area_tematica->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($area_tematica_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $area_tematica_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($area_tematica->Export == "" && $area_tematica->CurrentAction == "") { ?>
<?php } ?>
<?php if ($area_tematica->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$area_tematica_list->Page_Terminate();
?>
<?php

//
// Page class
//
class carea_tematica_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'area_tematica';

	// Page object name
	var $PageObjName = 'area_tematica_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $area_tematica;
		if ($area_tematica->UseTokenInUrl) $PageUrl .= "t=" . $area_tematica->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		if (@$_SESSION[EW_SESSION_MESSAGE] <> "") { // Append
			$_SESSION[EW_SESSION_MESSAGE] .= "<br>" . $v;
		} else {
			$_SESSION[EW_SESSION_MESSAGE] = $v;
		}
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage);
		if ($sMessage <> "") { // Message in Session, display
			echo "<p><span class=\"ewMessage\">" . $sMessage . "</span></p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $area_tematica;
		if ($area_tematica->UseTokenInUrl) {
			if ($objForm)
				return ($area_tematica->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($area_tematica->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function carea_tematica_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (area_tematica)
		$GLOBALS["area_tematica"] = new carea_tematica();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["area_tematica"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "area_tematicadelete.php";
		$this->MultiUpdateUrl = "area_tematicaupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'area_tematica', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();

		// List options
		$this->ListOptions = new cListOptions();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $area_tematica;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$area_tematica->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$area_tematica->Export = $_POST["exporttype"];
		} else {
			$area_tematica->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $area_tematica->Export; // Get export parameter, used in header
		$gsExportFile = $area_tematica->TableVar; // Get export file, used in header
		if ($area_tematica->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($area_tematica->Export == "word") {
			header('Content-Type: application/vnd.ms-word');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.doc');
		}

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}

	// Class variables
	var $ListOptions; // List options
	var $lDisplayRecs = 20;
	var $lStartRec;
	var $lStopRec;
	var $lTotalRecs = 0;
	var $lRecRange = 10;
	var $sSrchWhere = ""; // Search WHERE clause
	var $lRecCnt = 0; // Record count
	var $lEditRowCnt;
	var $lRowCnt;
	var $lRowIndex; // Row index
	var $lRecPerRow = 0;
	var $lColCnt = 0;
	var $sDbMasterFilter = ""; // Master filter
	var $sDbDetailFilter = ""; // Detail filter
	var $bMasterRecordExists;	
	var $sMultiSelectKey;
	var $RestoreSearch;

	//
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsSearchError, $Security, $area_tematica;

		// Search filters
		$sSrchAdvanced = ""; // Advanced search filter
		$sSrchBasic = ""; // Basic search filter
		$sFilter = "";
		if ($this->IsPageRequest()) { // Validate request

			// Set up records per page
			$this->SetUpDisplayRecs();

			// Handle reset command
			$this->ResetCmd();

			// Set up list options
			$this->SetupListOptions();

			// Get basic search values
			$this->LoadBasicSearchValues();

			// Restore search parms from Session
			$this->RestoreSearchParms();

			// Call Recordset SearchValidated event
			$area_tematica->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($area_tematica->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $area_tematica->getRecordsPerPage(); // Restore from Session
		} else {
			$this->lDisplayRecs = 20; // Load default
		}

		// Load Sorting Order
		$this->LoadSortOrder();

		// Build search criteria
		if ($sSrchAdvanced <> "")
			$this->sSrchWhere = ($this->sSrchWhere <> "") ? "(" . $this->sSrchWhere . ") AND (" . $sSrchAdvanced . ")" : $sSrchAdvanced;
		if ($sSrchBasic <> "")
			$this->sSrchWhere = ($this->sSrchWhere <> "") ? "(" . $this->sSrchWhere . ") AND (" . $sSrchBasic. ")" : $sSrchBasic;

		// Call Recordset_Searching event
		$area_tematica->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$area_tematica->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$area_tematica->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $area_tematica->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$area_tematica->setSessionWhere($sFilter);
		$area_tematica->CurrentFilter = "";

		// Export data only
		if (in_array($area_tematica->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($area_tematica->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $area_tematica;
		$sWrk = @$_GET[EW_TABLE_REC_PER_PAGE];
		if ($sWrk <> "") {
			if (is_numeric($sWrk)) {
				$this->lDisplayRecs = intval($sWrk);
			} else {
				if (strtolower($sWrk) == "all") { // Display all records
					$this->lDisplayRecs = -1;
				} else {
					$this->lDisplayRecs = 20; // Non-numeric, load default
				}
			}
			$area_tematica->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$area_tematica->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $area_tematica;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $area_tematica->ate_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $area_tematica->ate_des, $Keyword);
		return $sWhere;
	}

	// Build basic search SQL
	function BuildBasicSearchSql(&$Where, &$Fld, $Keyword) {
		$sFldExpression = ($Fld->FldVirtualExpression <> "") ? $Fld->FldVirtualExpression : $Fld->FldExpression;
		$lFldDataType = ($Fld->FldIsVirtual) ? EW_DATATYPE_STRING : $Fld->FldDataType;
		if ($lFldDataType == EW_DATATYPE_NUMBER) {
			$sWrk = $sFldExpression . " = " . ew_QuotedValue($Keyword, $lFldDataType);
		} else {
			$sWrk = $sFldExpression . " LIKE " . ew_QuotedValue("%" . $Keyword . "%", $lFldDataType);
		}
		if ($Where <> "") $Where .= " OR ";
		$Where .= $sWrk;
	}

	// Return basic search WHERE clause based on search keyword and type
	function BasicSearchWhere() {
		global $Security, $area_tematica;
		$sSearchStr = "";
		$sSearchKeyword = $area_tematica->BasicSearchKeyword;
		$sSearchType = $area_tematica->BasicSearchType;
		if ($sSearchKeyword <> "") {
			$sSearch = trim($sSearchKeyword);
			if ($sSearchType <> "") {
				while (strpos($sSearch, "  ") !== FALSE)
					$sSearch = str_replace("  ", " ", $sSearch);
				$arKeyword = explode(" ", trim($sSearch));
				foreach ($arKeyword as $sKeyword) {
					if ($sSearchStr <> "") $sSearchStr .= " " . $sSearchType . " ";
					$sSearchStr .= "(" . $this->BasicSearchSQL($sKeyword) . ")";
				}
			} else {
				$sSearchStr = $this->BasicSearchSQL($sSearch);
			}
		}
		if ($sSearchKeyword <> "") {
			$area_tematica->setSessionBasicSearchKeyword($sSearchKeyword);
			$area_tematica->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $area_tematica;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$area_tematica->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $area_tematica;
		$area_tematica->setSessionBasicSearchKeyword("");
		$area_tematica->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $area_tematica;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$area_tematica->BasicSearchKeyword = $area_tematica->getSessionBasicSearchKeyword();
			$area_tematica->BasicSearchType = $area_tematica->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $area_tematica;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$area_tematica->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$area_tematica->CurrentOrderType = @$_GET["ordertype"];
			$area_tematica->UpdateSort($area_tematica->ate_cod); // ate_cod
			$area_tematica->UpdateSort($area_tematica->ate_nom); // ate_nom
			$area_tematica->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $area_tematica;
		$sOrderBy = $area_tematica->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($area_tematica->SqlOrderBy() <> "") {
				$sOrderBy = $area_tematica->SqlOrderBy();
				$area_tematica->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $area_tematica;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$area_tematica->setSessionOrderBy($sOrderBy);
				$area_tematica->ate_cod->setSort("");
				$area_tematica->ate_nom->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$area_tematica->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $area_tematica;

		// "view"
		$this->ListOptions->Add("view");
		$item =& $this->ListOptions->Items["view"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// "edit"
		$this->ListOptions->Add("edit");
		$item =& $this->ListOptions->Items["edit"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// "delete"
		$this->ListOptions->Add("delete");
		$item =& $this->ListOptions->Items["delete"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// Call ListOptions_Load event
		$this->ListOptions_Load();
		if ($area_tematica->Export <> "" ||
			$area_tematica->CurrentAction == "gridadd" ||
			$area_tematica->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $area_tematica;
		$this->ListOptions->LoadDefault();

		// "view"
		$oListOpt =& $this->ListOptions->Items["view"];
		if ($oListOpt->Visible)
			$oListOpt->Body = "<a href=\"" . $this->ViewUrl . "\">" . $Language->Phrase("ViewLink") . "</a>";

		// "edit"
		$oListOpt =& $this->ListOptions->Items["edit"];
		if ($oListOpt->Visible) {
			$oListOpt->Body = "<a href=\"" . $this->EditUrl . "\">" . $Language->Phrase("EditLink") . "</a>";
		}

		// "delete"
		$oListOpt =& $this->ListOptions->Items["delete"];
		if ($oListOpt->Visible)
			$oListOpt->Body = "<a" . "" . " href=\"" . $this->DeleteUrl . "\">" . $Language->Phrase("DeleteLink") . "</a>";
		$this->RenderListOptionsExt();

		// Call ListOptions_Rendered event
		$this->ListOptions_Rendered();
	}

	function RenderListOptionsExt() {
		global $Security, $Language, $area_tematica;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $area_tematica;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$area_tematica->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$area_tematica->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $area_tematica->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$area_tematica->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$area_tematica->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$area_tematica->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $area_tematica;
		$area_tematica->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$area_tematica->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $area_tematica;

		// Call Recordset Selecting event
		$area_tematica->Recordset_Selecting($area_tematica->CurrentFilter);

		// Load List page SQL
		$sSql = $area_tematica->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$area_tematica->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $area_tematica;
		$sFilter = $area_tematica->KeyFilter();

		// Call Row Selecting event
		$area_tematica->Row_Selecting($sFilter);

		// Load SQL based on filter
		$area_tematica->CurrentFilter = $sFilter;
		$sSql = $area_tematica->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$area_tematica->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $area_tematica;
		$area_tematica->ate_cod->setDbValue($rs->fields('ate_cod'));
		$area_tematica->ate_nom->setDbValue($rs->fields('ate_nom'));
		$area_tematica->ate_des->setDbValue($rs->fields('ate_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $area_tematica;

		// Initialize URLs
		$this->ViewUrl = $area_tematica->ViewUrl();
		$this->EditUrl = $area_tematica->EditUrl();
		$this->InlineEditUrl = $area_tematica->InlineEditUrl();
		$this->CopyUrl = $area_tematica->CopyUrl();
		$this->InlineCopyUrl = $area_tematica->InlineCopyUrl();
		$this->DeleteUrl = $area_tematica->DeleteUrl();

		// Call Row_Rendering event
		$area_tematica->Row_Rendering();

		// Common render codes for all row types
		// ate_cod

		$area_tematica->ate_cod->CellCssStyle = ""; $area_tematica->ate_cod->CellCssClass = "";
		$area_tematica->ate_cod->CellAttrs = array(); $area_tematica->ate_cod->ViewAttrs = array(); $area_tematica->ate_cod->EditAttrs = array();

		// ate_nom
		$area_tematica->ate_nom->CellCssStyle = ""; $area_tematica->ate_nom->CellCssClass = "";
		$area_tematica->ate_nom->CellAttrs = array(); $area_tematica->ate_nom->ViewAttrs = array(); $area_tematica->ate_nom->EditAttrs = array();
		if ($area_tematica->RowType == EW_ROWTYPE_VIEW) { // View row

			// ate_cod
			$area_tematica->ate_cod->ViewValue = $area_tematica->ate_cod->CurrentValue;
			$area_tematica->ate_cod->CssStyle = "";
			$area_tematica->ate_cod->CssClass = "";
			$area_tematica->ate_cod->ViewCustomAttributes = "";

			// ate_nom
			$area_tematica->ate_nom->ViewValue = $area_tematica->ate_nom->CurrentValue;
			$area_tematica->ate_nom->CssStyle = "";
			$area_tematica->ate_nom->CssClass = "";
			$area_tematica->ate_nom->ViewCustomAttributes = "";

			// ate_cod
			$area_tematica->ate_cod->HrefValue = "";
			$area_tematica->ate_cod->TooltipValue = "";

			// ate_nom
			$area_tematica->ate_nom->HrefValue = "";
			$area_tematica->ate_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($area_tematica->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$area_tematica->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $area_tematica;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $area_tematica->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($area_tematica->ExportAll) {
			$this->lDisplayRecs = $this->lTotalRecs;
			$this->lStopRec = $this->lTotalRecs;
		} else { // Export one page only
			$this->SetUpStartRec(); // Set up start record position

			// Set the last record to display
			if ($this->lDisplayRecs < 0) {
				$this->lStopRec = $this->lTotalRecs;
			} else {
				$this->lStopRec = $this->lStartRec + $this->lDisplayRecs - 1;
			}
		}
		if ($bSelectLimit)
			$rs = $this->LoadRecordset($this->lStartRec-1, $this->lDisplayRecs);
		if (!$rs) {
			header("Content-Type:"); // Remove header
			header("Content-Disposition:");
			$this->ShowMessage();
			return;
		}
		if ($area_tematica->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($area_tematica, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($area_tematica->ate_cod);
				$ExportDoc->ExportCaption($area_tematica->ate_nom);
				$ExportDoc->EndExportRow();
			}
		}

		// Move to first record
		$this->lRecCnt = $this->lStartRec - 1;
		if (!$rs->EOF) {
			$rs->MoveFirst();
			if (!$bSelectLimit && $this->lStartRec > 1)
				$rs->Move($this->lStartRec - 1);
		}
		while (!$rs->EOF && $this->lRecCnt < $this->lStopRec) {
			$this->lRecCnt++;
			if (intval($this->lRecCnt) >= intval($this->lStartRec)) {
				$this->LoadRowValues($rs);

				// Render row
				$area_tematica->CssClass = "";
				$area_tematica->CssStyle = "";
				$area_tematica->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($area_tematica->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('ate_cod', $area_tematica->ate_cod->ExportValue($area_tematica->Export, $area_tematica->ExportOriginalValue));
					$XmlDoc->AddField('ate_nom', $area_tematica->ate_nom->ExportValue($area_tematica->Export, $area_tematica->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($area_tematica->ate_cod);
					$ExportDoc->ExportField($area_tematica->ate_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($area_tematica->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($area_tematica->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($area_tematica->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($area_tematica->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($area_tematica->ExportReturnUrl());
		} else {
			echo $ExportDoc->Text;
		}
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	function Message_Showing(&$msg) {

		// Example:
		//$msg = "your new message";

	}

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}

	// ListOptions Load event
	function ListOptions_Load() {

		// Example: 
		//$this->ListOptions->Add("new");
		//$this->ListOptions->Items["new"]->OnLeft = TRUE; // Link on left
		//$this->ListOptions->MoveItem("new", 0); // Move to first column

	}

	// ListOptions Rendered event
	function ListOptions_Rendered() {

		// Example: 
		//$this->ListOptions->Items["new"]->Body = "xxx";

	}
}
?>
