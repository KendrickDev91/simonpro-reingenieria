<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "unidadinfo.php" ?>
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
$unidad_list = new cunidad_list();
$Page =& $unidad_list;

// Page init
$unidad_list->Page_Init();

// Page main
$unidad_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($unidad->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var unidad_list = new ew_Page("unidad_list");

// page properties
unidad_list.PageID = "list"; // page ID
unidad_list.FormID = "funidadlist"; // form ID
var EW_PAGE_ID = unidad_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
unidad_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
unidad_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
unidad_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($unidad->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$unidad_list->lTotalRecs = $unidad->SelectRecordCount();
	} else {
		if ($rs = $unidad_list->LoadRecordset())
			$unidad_list->lTotalRecs = $rs->RecordCount();
	}
	$unidad_list->lStartRec = 1;
	if ($unidad_list->lDisplayRecs <= 0 || ($unidad->Export <> "" && $unidad->ExportAll)) // Display all records
		$unidad_list->lDisplayRecs = $unidad_list->lTotalRecs;
	if (!($unidad->Export <> "" && $unidad->ExportAll))
		$unidad_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $unidad_list->LoadRecordset($unidad_list->lStartRec-1, $unidad_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $unidad->TableCaption() ?>
<?php if ($unidad->Export == "" && $unidad->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $unidad_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $unidad_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $unidad_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $unidad_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($unidad->Export == "" && $unidad->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(unidad_list);" style="text-decoration: none;"><img id="unidad_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="unidad_list_SearchPanel">
<form name="funidadlistsrch" id="funidadlistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="unidad">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($unidad->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $unidad_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($unidad->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($unidad->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($unidad->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$unidad_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="funidadlist" id="funidadlist" class="ewForm" action="" method="post">
<div id="gmp_unidad" class="ewGridMiddlePanel">
<?php if ($unidad_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $unidad->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$unidad_list->RenderListOptions();

// Render list options (header, left)
$unidad_list->ListOptions->Render("header", "left");
?>
<?php if ($unidad->uni_cod->Visible) { // uni_cod ?>
	<?php if ($unidad->SortUrl($unidad->uni_cod) == "") { ?>
		<td><?php echo $unidad->uni_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $unidad->SortUrl($unidad->uni_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $unidad->uni_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($unidad->uni_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($unidad->uni_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($unidad->uni_nom->Visible) { // uni_nom ?>
	<?php if ($unidad->SortUrl($unidad->uni_nom) == "") { ?>
		<td><?php echo $unidad->uni_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $unidad->SortUrl($unidad->uni_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $unidad->uni_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($unidad->uni_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($unidad->uni_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($unidad->uni_abr->Visible) { // uni_abr ?>
	<?php if ($unidad->SortUrl($unidad->uni_abr) == "") { ?>
		<td><?php echo $unidad->uni_abr->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $unidad->SortUrl($unidad->uni_abr) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $unidad->uni_abr->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($unidad->uni_abr->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($unidad->uni_abr->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$unidad_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($unidad->ExportAll && $unidad->Export <> "") {
	$unidad_list->lStopRec = $unidad_list->lTotalRecs;
} else {
	$unidad_list->lStopRec = $unidad_list->lStartRec + $unidad_list->lDisplayRecs - 1; // Set the last record to display
}
$unidad_list->lRecCount = $unidad_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $unidad_list->lStartRec > 1)
		$rs->Move($unidad_list->lStartRec - 1);
}

// Initialize aggregate
$unidad->RowType = EW_ROWTYPE_AGGREGATEINIT;
$unidad_list->RenderRow();
$unidad_list->lRowCnt = 0;
while (($unidad->CurrentAction == "gridadd" || !$rs->EOF) &&
	$unidad_list->lRecCount < $unidad_list->lStopRec) {
	$unidad_list->lRecCount++;
	if (intval($unidad_list->lRecCount) >= intval($unidad_list->lStartRec)) {
		$unidad_list->lRowCnt++;

	// Init row class and style
	$unidad->CssClass = "";
	$unidad->CssStyle = "";
	$unidad->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($unidad->CurrentAction == "gridadd") {
		$unidad_list->LoadDefaultValues(); // Load default values
	} else {
		$unidad_list->LoadRowValues($rs); // Load row values
	}
	$unidad->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$unidad_list->RenderRow();

	// Render list options
	$unidad_list->RenderListOptions();
?>
	<tr<?php echo $unidad->RowAttributes() ?>>
<?php

// Render list options (body, left)
$unidad_list->ListOptions->Render("body", "left");
?>
	<?php if ($unidad->uni_cod->Visible) { // uni_cod ?>
		<td<?php echo $unidad->uni_cod->CellAttributes() ?>>
<div<?php echo $unidad->uni_cod->ViewAttributes() ?>><?php echo $unidad->uni_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($unidad->uni_nom->Visible) { // uni_nom ?>
		<td<?php echo $unidad->uni_nom->CellAttributes() ?>>
<div<?php echo $unidad->uni_nom->ViewAttributes() ?>><?php echo $unidad->uni_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($unidad->uni_abr->Visible) { // uni_abr ?>
		<td<?php echo $unidad->uni_abr->CellAttributes() ?>>
<div<?php echo $unidad->uni_abr->ViewAttributes() ?>><?php echo $unidad->uni_abr->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$unidad_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($unidad->CurrentAction <> "gridadd")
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
<?php if ($unidad->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($unidad->CurrentAction <> "gridadd" && $unidad->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($unidad_list->Pager)) $unidad_list->Pager = new cPrevNextPager($unidad_list->lStartRec, $unidad_list->lDisplayRecs, $unidad_list->lTotalRecs) ?>
<?php if ($unidad_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($unidad_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $unidad_list->PageUrl() ?>start=<?php echo $unidad_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($unidad_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $unidad_list->PageUrl() ?>start=<?php echo $unidad_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $unidad_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($unidad_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $unidad_list->PageUrl() ?>start=<?php echo $unidad_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($unidad_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $unidad_list->PageUrl() ?>start=<?php echo $unidad_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $unidad_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $unidad_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $unidad_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $unidad_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($unidad_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($unidad_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="unidad">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($unidad_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($unidad_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($unidad_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($unidad->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($unidad_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $unidad_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($unidad->Export == "" && $unidad->CurrentAction == "") { ?>
<?php } ?>
<?php if ($unidad->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$unidad_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cunidad_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'unidad';

	// Page object name
	var $PageObjName = 'unidad_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $unidad;
		if ($unidad->UseTokenInUrl) $PageUrl .= "t=" . $unidad->TableVar . "&"; // Add page token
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
		global $objForm, $unidad;
		if ($unidad->UseTokenInUrl) {
			if ($objForm)
				return ($unidad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($unidad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cunidad_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (unidad)
		$GLOBALS["unidad"] = new cunidad();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["unidad"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "unidaddelete.php";
		$this->MultiUpdateUrl = "unidadupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'unidad', TRUE);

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
		global $unidad;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$unidad->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$unidad->Export = $_POST["exporttype"];
		} else {
			$unidad->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $unidad->Export; // Get export parameter, used in header
		$gsExportFile = $unidad->TableVar; // Get export file, used in header
		if ($unidad->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($unidad->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $unidad;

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
			$unidad->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($unidad->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $unidad->getRecordsPerPage(); // Restore from Session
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
		$unidad->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$unidad->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$unidad->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $unidad->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$unidad->setSessionWhere($sFilter);
		$unidad->CurrentFilter = "";

		// Export data only
		if (in_array($unidad->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($unidad->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $unidad;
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
			$unidad->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$unidad->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $unidad;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $unidad->uni_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $unidad->uni_abr, $Keyword);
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
		global $Security, $unidad;
		$sSearchStr = "";
		$sSearchKeyword = $unidad->BasicSearchKeyword;
		$sSearchType = $unidad->BasicSearchType;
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
			$unidad->setSessionBasicSearchKeyword($sSearchKeyword);
			$unidad->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $unidad;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$unidad->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $unidad;
		$unidad->setSessionBasicSearchKeyword("");
		$unidad->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $unidad;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$unidad->BasicSearchKeyword = $unidad->getSessionBasicSearchKeyword();
			$unidad->BasicSearchType = $unidad->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $unidad;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$unidad->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$unidad->CurrentOrderType = @$_GET["ordertype"];
			$unidad->UpdateSort($unidad->uni_cod); // uni_cod
			$unidad->UpdateSort($unidad->uni_nom); // uni_nom
			$unidad->UpdateSort($unidad->uni_abr); // uni_abr
			$unidad->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $unidad;
		$sOrderBy = $unidad->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($unidad->SqlOrderBy() <> "") {
				$sOrderBy = $unidad->SqlOrderBy();
				$unidad->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $unidad;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$unidad->setSessionOrderBy($sOrderBy);
				$unidad->uni_cod->setSort("");
				$unidad->uni_nom->setSort("");
				$unidad->uni_abr->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$unidad->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $unidad;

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
		if ($unidad->Export <> "" ||
			$unidad->CurrentAction == "gridadd" ||
			$unidad->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $unidad;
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
		global $Security, $Language, $unidad;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $unidad;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$unidad->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$unidad->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $unidad->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$unidad->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$unidad->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$unidad->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $unidad;
		$unidad->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$unidad->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $unidad;

		// Call Recordset Selecting event
		$unidad->Recordset_Selecting($unidad->CurrentFilter);

		// Load List page SQL
		$sSql = $unidad->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$unidad->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $unidad;
		$sFilter = $unidad->KeyFilter();

		// Call Row Selecting event
		$unidad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$unidad->CurrentFilter = $sFilter;
		$sSql = $unidad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$unidad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $unidad;
		$unidad->uni_cod->setDbValue($rs->fields('uni_cod'));
		$unidad->uni_nom->setDbValue($rs->fields('uni_nom'));
		$unidad->uni_abr->setDbValue($rs->fields('uni_abr'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $unidad;

		// Initialize URLs
		$this->ViewUrl = $unidad->ViewUrl();
		$this->EditUrl = $unidad->EditUrl();
		$this->InlineEditUrl = $unidad->InlineEditUrl();
		$this->CopyUrl = $unidad->CopyUrl();
		$this->InlineCopyUrl = $unidad->InlineCopyUrl();
		$this->DeleteUrl = $unidad->DeleteUrl();

		// Call Row_Rendering event
		$unidad->Row_Rendering();

		// Common render codes for all row types
		// uni_cod

		$unidad->uni_cod->CellCssStyle = ""; $unidad->uni_cod->CellCssClass = "";
		$unidad->uni_cod->CellAttrs = array(); $unidad->uni_cod->ViewAttrs = array(); $unidad->uni_cod->EditAttrs = array();

		// uni_nom
		$unidad->uni_nom->CellCssStyle = ""; $unidad->uni_nom->CellCssClass = "";
		$unidad->uni_nom->CellAttrs = array(); $unidad->uni_nom->ViewAttrs = array(); $unidad->uni_nom->EditAttrs = array();

		// uni_abr
		$unidad->uni_abr->CellCssStyle = ""; $unidad->uni_abr->CellCssClass = "";
		$unidad->uni_abr->CellAttrs = array(); $unidad->uni_abr->ViewAttrs = array(); $unidad->uni_abr->EditAttrs = array();
		if ($unidad->RowType == EW_ROWTYPE_VIEW) { // View row

			// uni_cod
			$unidad->uni_cod->ViewValue = $unidad->uni_cod->CurrentValue;
			$unidad->uni_cod->CssStyle = "";
			$unidad->uni_cod->CssClass = "";
			$unidad->uni_cod->ViewCustomAttributes = "";

			// uni_nom
			$unidad->uni_nom->ViewValue = $unidad->uni_nom->CurrentValue;
			$unidad->uni_nom->CssStyle = "";
			$unidad->uni_nom->CssClass = "";
			$unidad->uni_nom->ViewCustomAttributes = "";

			// uni_abr
			$unidad->uni_abr->ViewValue = $unidad->uni_abr->CurrentValue;
			$unidad->uni_abr->CssStyle = "";
			$unidad->uni_abr->CssClass = "";
			$unidad->uni_abr->ViewCustomAttributes = "";

			// uni_cod
			$unidad->uni_cod->HrefValue = "";
			$unidad->uni_cod->TooltipValue = "";

			// uni_nom
			$unidad->uni_nom->HrefValue = "";
			$unidad->uni_nom->TooltipValue = "";

			// uni_abr
			$unidad->uni_abr->HrefValue = "";
			$unidad->uni_abr->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($unidad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$unidad->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $unidad;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $unidad->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($unidad->ExportAll) {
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
		if ($unidad->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($unidad, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($unidad->uni_cod);
				$ExportDoc->ExportCaption($unidad->uni_nom);
				$ExportDoc->ExportCaption($unidad->uni_abr);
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
				$unidad->CssClass = "";
				$unidad->CssStyle = "";
				$unidad->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($unidad->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('uni_cod', $unidad->uni_cod->ExportValue($unidad->Export, $unidad->ExportOriginalValue));
					$XmlDoc->AddField('uni_nom', $unidad->uni_nom->ExportValue($unidad->Export, $unidad->ExportOriginalValue));
					$XmlDoc->AddField('uni_abr', $unidad->uni_abr->ExportValue($unidad->Export, $unidad->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($unidad->uni_cod);
					$ExportDoc->ExportField($unidad->uni_nom);
					$ExportDoc->ExportField($unidad->uni_abr);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($unidad->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($unidad->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($unidad->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($unidad->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($unidad->ExportReturnUrl());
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
