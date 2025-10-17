<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "proceso_tipoinfo.php" ?>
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
$proceso_tipo_list = new cproceso_tipo_list();
$Page =& $proceso_tipo_list;

// Page init
$proceso_tipo_list->Page_Init();

// Page main
$proceso_tipo_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($proceso_tipo->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var proceso_tipo_list = new ew_Page("proceso_tipo_list");

// page properties
proceso_tipo_list.PageID = "list"; // page ID
proceso_tipo_list.FormID = "fproceso_tipolist"; // form ID
var EW_PAGE_ID = proceso_tipo_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
proceso_tipo_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
proceso_tipo_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
proceso_tipo_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($proceso_tipo->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$proceso_tipo_list->lTotalRecs = $proceso_tipo->SelectRecordCount();
	} else {
		if ($rs = $proceso_tipo_list->LoadRecordset())
			$proceso_tipo_list->lTotalRecs = $rs->RecordCount();
	}
	$proceso_tipo_list->lStartRec = 1;
	if ($proceso_tipo_list->lDisplayRecs <= 0 || ($proceso_tipo->Export <> "" && $proceso_tipo->ExportAll)) // Display all records
		$proceso_tipo_list->lDisplayRecs = $proceso_tipo_list->lTotalRecs;
	if (!($proceso_tipo->Export <> "" && $proceso_tipo->ExportAll))
		$proceso_tipo_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $proceso_tipo_list->LoadRecordset($proceso_tipo_list->lStartRec-1, $proceso_tipo_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $proceso_tipo->TableCaption() ?>
<?php if ($proceso_tipo->Export == "" && $proceso_tipo->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $proceso_tipo_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proceso_tipo_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proceso_tipo_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proceso_tipo_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($proceso_tipo->Export == "" && $proceso_tipo->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(proceso_tipo_list);" style="text-decoration: none;"><img id="proceso_tipo_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="proceso_tipo_list_SearchPanel">
<form name="fproceso_tipolistsrch" id="fproceso_tipolistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="proceso_tipo">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($proceso_tipo->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $proceso_tipo_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($proceso_tipo->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($proceso_tipo->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($proceso_tipo->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$proceso_tipo_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fproceso_tipolist" id="fproceso_tipolist" class="ewForm" action="" method="post">
<div id="gmp_proceso_tipo" class="ewGridMiddlePanel">
<?php if ($proceso_tipo_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $proceso_tipo->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$proceso_tipo_list->RenderListOptions();

// Render list options (header, left)
$proceso_tipo_list->ListOptions->Render("header", "left");
?>
<?php if ($proceso_tipo->prt_cod->Visible) { // prt_cod ?>
	<?php if ($proceso_tipo->SortUrl($proceso_tipo->prt_cod) == "") { ?>
		<td><?php echo $proceso_tipo->prt_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $proceso_tipo->SortUrl($proceso_tipo->prt_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $proceso_tipo->prt_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($proceso_tipo->prt_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($proceso_tipo->prt_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($proceso_tipo->prt_nom->Visible) { // prt_nom ?>
	<?php if ($proceso_tipo->SortUrl($proceso_tipo->prt_nom) == "") { ?>
		<td><?php echo $proceso_tipo->prt_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $proceso_tipo->SortUrl($proceso_tipo->prt_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $proceso_tipo->prt_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($proceso_tipo->prt_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($proceso_tipo->prt_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$proceso_tipo_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($proceso_tipo->ExportAll && $proceso_tipo->Export <> "") {
	$proceso_tipo_list->lStopRec = $proceso_tipo_list->lTotalRecs;
} else {
	$proceso_tipo_list->lStopRec = $proceso_tipo_list->lStartRec + $proceso_tipo_list->lDisplayRecs - 1; // Set the last record to display
}
$proceso_tipo_list->lRecCount = $proceso_tipo_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $proceso_tipo_list->lStartRec > 1)
		$rs->Move($proceso_tipo_list->lStartRec - 1);
}

// Initialize aggregate
$proceso_tipo->RowType = EW_ROWTYPE_AGGREGATEINIT;
$proceso_tipo_list->RenderRow();
$proceso_tipo_list->lRowCnt = 0;
while (($proceso_tipo->CurrentAction == "gridadd" || !$rs->EOF) &&
	$proceso_tipo_list->lRecCount < $proceso_tipo_list->lStopRec) {
	$proceso_tipo_list->lRecCount++;
	if (intval($proceso_tipo_list->lRecCount) >= intval($proceso_tipo_list->lStartRec)) {
		$proceso_tipo_list->lRowCnt++;

	// Init row class and style
	$proceso_tipo->CssClass = "";
	$proceso_tipo->CssStyle = "";
	$proceso_tipo->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($proceso_tipo->CurrentAction == "gridadd") {
		$proceso_tipo_list->LoadDefaultValues(); // Load default values
	} else {
		$proceso_tipo_list->LoadRowValues($rs); // Load row values
	}
	$proceso_tipo->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$proceso_tipo_list->RenderRow();

	// Render list options
	$proceso_tipo_list->RenderListOptions();
?>
	<tr<?php echo $proceso_tipo->RowAttributes() ?>>
<?php

// Render list options (body, left)
$proceso_tipo_list->ListOptions->Render("body", "left");
?>
	<?php if ($proceso_tipo->prt_cod->Visible) { // prt_cod ?>
		<td<?php echo $proceso_tipo->prt_cod->CellAttributes() ?>>
<div<?php echo $proceso_tipo->prt_cod->ViewAttributes() ?>><?php echo $proceso_tipo->prt_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($proceso_tipo->prt_nom->Visible) { // prt_nom ?>
		<td<?php echo $proceso_tipo->prt_nom->CellAttributes() ?>>
<div<?php echo $proceso_tipo->prt_nom->ViewAttributes() ?>><?php echo $proceso_tipo->prt_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$proceso_tipo_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($proceso_tipo->CurrentAction <> "gridadd")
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
<?php if ($proceso_tipo->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($proceso_tipo->CurrentAction <> "gridadd" && $proceso_tipo->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($proceso_tipo_list->Pager)) $proceso_tipo_list->Pager = new cPrevNextPager($proceso_tipo_list->lStartRec, $proceso_tipo_list->lDisplayRecs, $proceso_tipo_list->lTotalRecs) ?>
<?php if ($proceso_tipo_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($proceso_tipo_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $proceso_tipo_list->PageUrl() ?>start=<?php echo $proceso_tipo_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($proceso_tipo_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $proceso_tipo_list->PageUrl() ?>start=<?php echo $proceso_tipo_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $proceso_tipo_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($proceso_tipo_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $proceso_tipo_list->PageUrl() ?>start=<?php echo $proceso_tipo_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($proceso_tipo_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $proceso_tipo_list->PageUrl() ?>start=<?php echo $proceso_tipo_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $proceso_tipo_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $proceso_tipo_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $proceso_tipo_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $proceso_tipo_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($proceso_tipo_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($proceso_tipo_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="proceso_tipo">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($proceso_tipo_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($proceso_tipo_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($proceso_tipo_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($proceso_tipo->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($proceso_tipo_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $proceso_tipo_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($proceso_tipo->Export == "" && $proceso_tipo->CurrentAction == "") { ?>
<?php } ?>
<?php if ($proceso_tipo->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$proceso_tipo_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cproceso_tipo_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'proceso_tipo';

	// Page object name
	var $PageObjName = 'proceso_tipo_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $proceso_tipo;
		if ($proceso_tipo->UseTokenInUrl) $PageUrl .= "t=" . $proceso_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $proceso_tipo;
		if ($proceso_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($proceso_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($proceso_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cproceso_tipo_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (proceso_tipo)
		$GLOBALS["proceso_tipo"] = new cproceso_tipo();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["proceso_tipo"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "proceso_tipodelete.php";
		$this->MultiUpdateUrl = "proceso_tipoupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'proceso_tipo', TRUE);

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
		global $proceso_tipo;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$proceso_tipo->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$proceso_tipo->Export = $_POST["exporttype"];
		} else {
			$proceso_tipo->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $proceso_tipo->Export; // Get export parameter, used in header
		$gsExportFile = $proceso_tipo->TableVar; // Get export file, used in header
		if ($proceso_tipo->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($proceso_tipo->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $proceso_tipo;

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
			$proceso_tipo->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($proceso_tipo->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $proceso_tipo->getRecordsPerPage(); // Restore from Session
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
		$proceso_tipo->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$proceso_tipo->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$proceso_tipo->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $proceso_tipo->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$proceso_tipo->setSessionWhere($sFilter);
		$proceso_tipo->CurrentFilter = "";

		// Export data only
		if (in_array($proceso_tipo->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($proceso_tipo->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $proceso_tipo;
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
			$proceso_tipo->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$proceso_tipo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $proceso_tipo;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $proceso_tipo->prt_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $proceso_tipo->prt_obs, $Keyword);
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
		global $Security, $proceso_tipo;
		$sSearchStr = "";
		$sSearchKeyword = $proceso_tipo->BasicSearchKeyword;
		$sSearchType = $proceso_tipo->BasicSearchType;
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
			$proceso_tipo->setSessionBasicSearchKeyword($sSearchKeyword);
			$proceso_tipo->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $proceso_tipo;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$proceso_tipo->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $proceso_tipo;
		$proceso_tipo->setSessionBasicSearchKeyword("");
		$proceso_tipo->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $proceso_tipo;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$proceso_tipo->BasicSearchKeyword = $proceso_tipo->getSessionBasicSearchKeyword();
			$proceso_tipo->BasicSearchType = $proceso_tipo->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $proceso_tipo;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$proceso_tipo->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$proceso_tipo->CurrentOrderType = @$_GET["ordertype"];
			$proceso_tipo->UpdateSort($proceso_tipo->prt_cod); // prt_cod
			$proceso_tipo->UpdateSort($proceso_tipo->prt_nom); // prt_nom
			$proceso_tipo->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $proceso_tipo;
		$sOrderBy = $proceso_tipo->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($proceso_tipo->SqlOrderBy() <> "") {
				$sOrderBy = $proceso_tipo->SqlOrderBy();
				$proceso_tipo->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $proceso_tipo;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$proceso_tipo->setSessionOrderBy($sOrderBy);
				$proceso_tipo->prt_cod->setSort("");
				$proceso_tipo->prt_nom->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$proceso_tipo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $proceso_tipo;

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
		if ($proceso_tipo->Export <> "" ||
			$proceso_tipo->CurrentAction == "gridadd" ||
			$proceso_tipo->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $proceso_tipo;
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
		global $Security, $Language, $proceso_tipo;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $proceso_tipo;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$proceso_tipo->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$proceso_tipo->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $proceso_tipo->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$proceso_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$proceso_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$proceso_tipo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $proceso_tipo;
		$proceso_tipo->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$proceso_tipo->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $proceso_tipo;

		// Call Recordset Selecting event
		$proceso_tipo->Recordset_Selecting($proceso_tipo->CurrentFilter);

		// Load List page SQL
		$sSql = $proceso_tipo->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$proceso_tipo->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $proceso_tipo;
		$sFilter = $proceso_tipo->KeyFilter();

		// Call Row Selecting event
		$proceso_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$proceso_tipo->CurrentFilter = $sFilter;
		$sSql = $proceso_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$proceso_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $proceso_tipo;
		$proceso_tipo->prt_cod->setDbValue($rs->fields('prt_cod'));
		$proceso_tipo->prt_nom->setDbValue($rs->fields('prt_nom'));
		$proceso_tipo->prt_obs->setDbValue($rs->fields('prt_obs'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $proceso_tipo;

		// Initialize URLs
		$this->ViewUrl = $proceso_tipo->ViewUrl();
		$this->EditUrl = $proceso_tipo->EditUrl();
		$this->InlineEditUrl = $proceso_tipo->InlineEditUrl();
		$this->CopyUrl = $proceso_tipo->CopyUrl();
		$this->InlineCopyUrl = $proceso_tipo->InlineCopyUrl();
		$this->DeleteUrl = $proceso_tipo->DeleteUrl();

		// Call Row_Rendering event
		$proceso_tipo->Row_Rendering();

		// Common render codes for all row types
		// prt_cod

		$proceso_tipo->prt_cod->CellCssStyle = ""; $proceso_tipo->prt_cod->CellCssClass = "";
		$proceso_tipo->prt_cod->CellAttrs = array(); $proceso_tipo->prt_cod->ViewAttrs = array(); $proceso_tipo->prt_cod->EditAttrs = array();

		// prt_nom
		$proceso_tipo->prt_nom->CellCssStyle = ""; $proceso_tipo->prt_nom->CellCssClass = "";
		$proceso_tipo->prt_nom->CellAttrs = array(); $proceso_tipo->prt_nom->ViewAttrs = array(); $proceso_tipo->prt_nom->EditAttrs = array();
		if ($proceso_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// prt_cod
			$proceso_tipo->prt_cod->ViewValue = $proceso_tipo->prt_cod->CurrentValue;
			$proceso_tipo->prt_cod->CssStyle = "";
			$proceso_tipo->prt_cod->CssClass = "";
			$proceso_tipo->prt_cod->ViewCustomAttributes = "";

			// prt_nom
			$proceso_tipo->prt_nom->ViewValue = $proceso_tipo->prt_nom->CurrentValue;
			$proceso_tipo->prt_nom->CssStyle = "";
			$proceso_tipo->prt_nom->CssClass = "";
			$proceso_tipo->prt_nom->ViewCustomAttributes = "";

			// prt_cod
			$proceso_tipo->prt_cod->HrefValue = "";
			$proceso_tipo->prt_cod->TooltipValue = "";

			// prt_nom
			$proceso_tipo->prt_nom->HrefValue = "";
			$proceso_tipo->prt_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($proceso_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$proceso_tipo->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $proceso_tipo;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $proceso_tipo->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($proceso_tipo->ExportAll) {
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
		if ($proceso_tipo->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($proceso_tipo, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($proceso_tipo->prt_cod);
				$ExportDoc->ExportCaption($proceso_tipo->prt_nom);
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
				$proceso_tipo->CssClass = "";
				$proceso_tipo->CssStyle = "";
				$proceso_tipo->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($proceso_tipo->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('prt_cod', $proceso_tipo->prt_cod->ExportValue($proceso_tipo->Export, $proceso_tipo->ExportOriginalValue));
					$XmlDoc->AddField('prt_nom', $proceso_tipo->prt_nom->ExportValue($proceso_tipo->Export, $proceso_tipo->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($proceso_tipo->prt_cod);
					$ExportDoc->ExportField($proceso_tipo->prt_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($proceso_tipo->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($proceso_tipo->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($proceso_tipo->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($proceso_tipo->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($proceso_tipo->ExportReturnUrl());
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
