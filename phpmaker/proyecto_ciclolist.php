<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "proyecto_cicloinfo.php" ?>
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
$proyecto_ciclo_list = new cproyecto_ciclo_list();
$Page =& $proyecto_ciclo_list;

// Page init
$proyecto_ciclo_list->Page_Init();

// Page main
$proyecto_ciclo_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($proyecto_ciclo->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var proyecto_ciclo_list = new ew_Page("proyecto_ciclo_list");

// page properties
proyecto_ciclo_list.PageID = "list"; // page ID
proyecto_ciclo_list.FormID = "fproyecto_ciclolist"; // form ID
var EW_PAGE_ID = proyecto_ciclo_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
proyecto_ciclo_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
proyecto_ciclo_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
proyecto_ciclo_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($proyecto_ciclo->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$proyecto_ciclo_list->lTotalRecs = $proyecto_ciclo->SelectRecordCount();
	} else {
		if ($rs = $proyecto_ciclo_list->LoadRecordset())
			$proyecto_ciclo_list->lTotalRecs = $rs->RecordCount();
	}
	$proyecto_ciclo_list->lStartRec = 1;
	if ($proyecto_ciclo_list->lDisplayRecs <= 0 || ($proyecto_ciclo->Export <> "" && $proyecto_ciclo->ExportAll)) // Display all records
		$proyecto_ciclo_list->lDisplayRecs = $proyecto_ciclo_list->lTotalRecs;
	if (!($proyecto_ciclo->Export <> "" && $proyecto_ciclo->ExportAll))
		$proyecto_ciclo_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $proyecto_ciclo_list->LoadRecordset($proyecto_ciclo_list->lStartRec-1, $proyecto_ciclo_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $proyecto_ciclo->TableCaption() ?>
<?php if ($proyecto_ciclo->Export == "" && $proyecto_ciclo->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $proyecto_ciclo_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proyecto_ciclo_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proyecto_ciclo_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proyecto_ciclo_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($proyecto_ciclo->Export == "" && $proyecto_ciclo->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(proyecto_ciclo_list);" style="text-decoration: none;"><img id="proyecto_ciclo_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="proyecto_ciclo_list_SearchPanel">
<form name="fproyecto_ciclolistsrch" id="fproyecto_ciclolistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="proyecto_ciclo">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($proyecto_ciclo->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $proyecto_ciclo_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($proyecto_ciclo->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($proyecto_ciclo->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($proyecto_ciclo->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$proyecto_ciclo_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fproyecto_ciclolist" id="fproyecto_ciclolist" class="ewForm" action="" method="post">
<div id="gmp_proyecto_ciclo" class="ewGridMiddlePanel">
<?php if ($proyecto_ciclo_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $proyecto_ciclo->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$proyecto_ciclo_list->RenderListOptions();

// Render list options (header, left)
$proyecto_ciclo_list->ListOptions->Render("header", "left");
?>
<?php if ($proyecto_ciclo->pci_cod->Visible) { // pci_cod ?>
	<?php if ($proyecto_ciclo->SortUrl($proyecto_ciclo->pci_cod) == "") { ?>
		<td><?php echo $proyecto_ciclo->pci_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $proyecto_ciclo->SortUrl($proyecto_ciclo->pci_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $proyecto_ciclo->pci_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($proyecto_ciclo->pci_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($proyecto_ciclo->pci_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($proyecto_ciclo->pci_nom->Visible) { // pci_nom ?>
	<?php if ($proyecto_ciclo->SortUrl($proyecto_ciclo->pci_nom) == "") { ?>
		<td><?php echo $proyecto_ciclo->pci_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $proyecto_ciclo->SortUrl($proyecto_ciclo->pci_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $proyecto_ciclo->pci_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($proyecto_ciclo->pci_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($proyecto_ciclo->pci_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$proyecto_ciclo_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($proyecto_ciclo->ExportAll && $proyecto_ciclo->Export <> "") {
	$proyecto_ciclo_list->lStopRec = $proyecto_ciclo_list->lTotalRecs;
} else {
	$proyecto_ciclo_list->lStopRec = $proyecto_ciclo_list->lStartRec + $proyecto_ciclo_list->lDisplayRecs - 1; // Set the last record to display
}
$proyecto_ciclo_list->lRecCount = $proyecto_ciclo_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $proyecto_ciclo_list->lStartRec > 1)
		$rs->Move($proyecto_ciclo_list->lStartRec - 1);
}

// Initialize aggregate
$proyecto_ciclo->RowType = EW_ROWTYPE_AGGREGATEINIT;
$proyecto_ciclo_list->RenderRow();
$proyecto_ciclo_list->lRowCnt = 0;
while (($proyecto_ciclo->CurrentAction == "gridadd" || !$rs->EOF) &&
	$proyecto_ciclo_list->lRecCount < $proyecto_ciclo_list->lStopRec) {
	$proyecto_ciclo_list->lRecCount++;
	if (intval($proyecto_ciclo_list->lRecCount) >= intval($proyecto_ciclo_list->lStartRec)) {
		$proyecto_ciclo_list->lRowCnt++;

	// Init row class and style
	$proyecto_ciclo->CssClass = "";
	$proyecto_ciclo->CssStyle = "";
	$proyecto_ciclo->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($proyecto_ciclo->CurrentAction == "gridadd") {
		$proyecto_ciclo_list->LoadDefaultValues(); // Load default values
	} else {
		$proyecto_ciclo_list->LoadRowValues($rs); // Load row values
	}
	$proyecto_ciclo->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$proyecto_ciclo_list->RenderRow();

	// Render list options
	$proyecto_ciclo_list->RenderListOptions();
?>
	<tr<?php echo $proyecto_ciclo->RowAttributes() ?>>
<?php

// Render list options (body, left)
$proyecto_ciclo_list->ListOptions->Render("body", "left");
?>
	<?php if ($proyecto_ciclo->pci_cod->Visible) { // pci_cod ?>
		<td<?php echo $proyecto_ciclo->pci_cod->CellAttributes() ?>>
<div<?php echo $proyecto_ciclo->pci_cod->ViewAttributes() ?>><?php echo $proyecto_ciclo->pci_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($proyecto_ciclo->pci_nom->Visible) { // pci_nom ?>
		<td<?php echo $proyecto_ciclo->pci_nom->CellAttributes() ?>>
<div<?php echo $proyecto_ciclo->pci_nom->ViewAttributes() ?>><?php echo $proyecto_ciclo->pci_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$proyecto_ciclo_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($proyecto_ciclo->CurrentAction <> "gridadd")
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
<?php if ($proyecto_ciclo->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($proyecto_ciclo->CurrentAction <> "gridadd" && $proyecto_ciclo->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($proyecto_ciclo_list->Pager)) $proyecto_ciclo_list->Pager = new cPrevNextPager($proyecto_ciclo_list->lStartRec, $proyecto_ciclo_list->lDisplayRecs, $proyecto_ciclo_list->lTotalRecs) ?>
<?php if ($proyecto_ciclo_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($proyecto_ciclo_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $proyecto_ciclo_list->PageUrl() ?>start=<?php echo $proyecto_ciclo_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($proyecto_ciclo_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $proyecto_ciclo_list->PageUrl() ?>start=<?php echo $proyecto_ciclo_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $proyecto_ciclo_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($proyecto_ciclo_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $proyecto_ciclo_list->PageUrl() ?>start=<?php echo $proyecto_ciclo_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($proyecto_ciclo_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $proyecto_ciclo_list->PageUrl() ?>start=<?php echo $proyecto_ciclo_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $proyecto_ciclo_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $proyecto_ciclo_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $proyecto_ciclo_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $proyecto_ciclo_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($proyecto_ciclo_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($proyecto_ciclo_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="proyecto_ciclo">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($proyecto_ciclo_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($proyecto_ciclo_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($proyecto_ciclo_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($proyecto_ciclo->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($proyecto_ciclo_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $proyecto_ciclo_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($proyecto_ciclo->Export == "" && $proyecto_ciclo->CurrentAction == "") { ?>
<?php } ?>
<?php if ($proyecto_ciclo->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$proyecto_ciclo_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cproyecto_ciclo_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'proyecto_ciclo';

	// Page object name
	var $PageObjName = 'proyecto_ciclo_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $proyecto_ciclo;
		if ($proyecto_ciclo->UseTokenInUrl) $PageUrl .= "t=" . $proyecto_ciclo->TableVar . "&"; // Add page token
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
		global $objForm, $proyecto_ciclo;
		if ($proyecto_ciclo->UseTokenInUrl) {
			if ($objForm)
				return ($proyecto_ciclo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($proyecto_ciclo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cproyecto_ciclo_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (proyecto_ciclo)
		$GLOBALS["proyecto_ciclo"] = new cproyecto_ciclo();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["proyecto_ciclo"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "proyecto_ciclodelete.php";
		$this->MultiUpdateUrl = "proyecto_cicloupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'proyecto_ciclo', TRUE);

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
		global $proyecto_ciclo;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$proyecto_ciclo->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$proyecto_ciclo->Export = $_POST["exporttype"];
		} else {
			$proyecto_ciclo->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $proyecto_ciclo->Export; // Get export parameter, used in header
		$gsExportFile = $proyecto_ciclo->TableVar; // Get export file, used in header
		if ($proyecto_ciclo->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($proyecto_ciclo->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $proyecto_ciclo;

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
			$proyecto_ciclo->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($proyecto_ciclo->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $proyecto_ciclo->getRecordsPerPage(); // Restore from Session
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
		$proyecto_ciclo->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$proyecto_ciclo->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$proyecto_ciclo->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $proyecto_ciclo->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$proyecto_ciclo->setSessionWhere($sFilter);
		$proyecto_ciclo->CurrentFilter = "";

		// Export data only
		if (in_array($proyecto_ciclo->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($proyecto_ciclo->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $proyecto_ciclo;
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
			$proyecto_ciclo->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$proyecto_ciclo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $proyecto_ciclo;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $proyecto_ciclo->pci_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $proyecto_ciclo->pci_obs, $Keyword);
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
		global $Security, $proyecto_ciclo;
		$sSearchStr = "";
		$sSearchKeyword = $proyecto_ciclo->BasicSearchKeyword;
		$sSearchType = $proyecto_ciclo->BasicSearchType;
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
			$proyecto_ciclo->setSessionBasicSearchKeyword($sSearchKeyword);
			$proyecto_ciclo->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $proyecto_ciclo;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$proyecto_ciclo->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $proyecto_ciclo;
		$proyecto_ciclo->setSessionBasicSearchKeyword("");
		$proyecto_ciclo->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $proyecto_ciclo;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$proyecto_ciclo->BasicSearchKeyword = $proyecto_ciclo->getSessionBasicSearchKeyword();
			$proyecto_ciclo->BasicSearchType = $proyecto_ciclo->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $proyecto_ciclo;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$proyecto_ciclo->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$proyecto_ciclo->CurrentOrderType = @$_GET["ordertype"];
			$proyecto_ciclo->UpdateSort($proyecto_ciclo->pci_cod); // pci_cod
			$proyecto_ciclo->UpdateSort($proyecto_ciclo->pci_nom); // pci_nom
			$proyecto_ciclo->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $proyecto_ciclo;
		$sOrderBy = $proyecto_ciclo->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($proyecto_ciclo->SqlOrderBy() <> "") {
				$sOrderBy = $proyecto_ciclo->SqlOrderBy();
				$proyecto_ciclo->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $proyecto_ciclo;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$proyecto_ciclo->setSessionOrderBy($sOrderBy);
				$proyecto_ciclo->pci_cod->setSort("");
				$proyecto_ciclo->pci_nom->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$proyecto_ciclo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $proyecto_ciclo;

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
		if ($proyecto_ciclo->Export <> "" ||
			$proyecto_ciclo->CurrentAction == "gridadd" ||
			$proyecto_ciclo->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $proyecto_ciclo;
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
		global $Security, $Language, $proyecto_ciclo;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $proyecto_ciclo;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$proyecto_ciclo->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$proyecto_ciclo->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $proyecto_ciclo->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$proyecto_ciclo->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$proyecto_ciclo->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$proyecto_ciclo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $proyecto_ciclo;
		$proyecto_ciclo->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$proyecto_ciclo->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $proyecto_ciclo;

		// Call Recordset Selecting event
		$proyecto_ciclo->Recordset_Selecting($proyecto_ciclo->CurrentFilter);

		// Load List page SQL
		$sSql = $proyecto_ciclo->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$proyecto_ciclo->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $proyecto_ciclo;
		$sFilter = $proyecto_ciclo->KeyFilter();

		// Call Row Selecting event
		$proyecto_ciclo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$proyecto_ciclo->CurrentFilter = $sFilter;
		$sSql = $proyecto_ciclo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$proyecto_ciclo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $proyecto_ciclo;
		$proyecto_ciclo->pci_cod->setDbValue($rs->fields('pci_cod'));
		$proyecto_ciclo->pci_nom->setDbValue($rs->fields('pci_nom'));
		$proyecto_ciclo->pci_obs->setDbValue($rs->fields('pci_obs'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $proyecto_ciclo;

		// Initialize URLs
		$this->ViewUrl = $proyecto_ciclo->ViewUrl();
		$this->EditUrl = $proyecto_ciclo->EditUrl();
		$this->InlineEditUrl = $proyecto_ciclo->InlineEditUrl();
		$this->CopyUrl = $proyecto_ciclo->CopyUrl();
		$this->InlineCopyUrl = $proyecto_ciclo->InlineCopyUrl();
		$this->DeleteUrl = $proyecto_ciclo->DeleteUrl();

		// Call Row_Rendering event
		$proyecto_ciclo->Row_Rendering();

		// Common render codes for all row types
		// pci_cod

		$proyecto_ciclo->pci_cod->CellCssStyle = ""; $proyecto_ciclo->pci_cod->CellCssClass = "";
		$proyecto_ciclo->pci_cod->CellAttrs = array(); $proyecto_ciclo->pci_cod->ViewAttrs = array(); $proyecto_ciclo->pci_cod->EditAttrs = array();

		// pci_nom
		$proyecto_ciclo->pci_nom->CellCssStyle = ""; $proyecto_ciclo->pci_nom->CellCssClass = "";
		$proyecto_ciclo->pci_nom->CellAttrs = array(); $proyecto_ciclo->pci_nom->ViewAttrs = array(); $proyecto_ciclo->pci_nom->EditAttrs = array();
		if ($proyecto_ciclo->RowType == EW_ROWTYPE_VIEW) { // View row

			// pci_cod
			$proyecto_ciclo->pci_cod->ViewValue = $proyecto_ciclo->pci_cod->CurrentValue;
			$proyecto_ciclo->pci_cod->CssStyle = "";
			$proyecto_ciclo->pci_cod->CssClass = "";
			$proyecto_ciclo->pci_cod->ViewCustomAttributes = "";

			// pci_nom
			$proyecto_ciclo->pci_nom->ViewValue = $proyecto_ciclo->pci_nom->CurrentValue;
			$proyecto_ciclo->pci_nom->CssStyle = "";
			$proyecto_ciclo->pci_nom->CssClass = "";
			$proyecto_ciclo->pci_nom->ViewCustomAttributes = "";

			// pci_cod
			$proyecto_ciclo->pci_cod->HrefValue = "";
			$proyecto_ciclo->pci_cod->TooltipValue = "";

			// pci_nom
			$proyecto_ciclo->pci_nom->HrefValue = "";
			$proyecto_ciclo->pci_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($proyecto_ciclo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$proyecto_ciclo->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $proyecto_ciclo;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $proyecto_ciclo->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($proyecto_ciclo->ExportAll) {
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
		if ($proyecto_ciclo->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($proyecto_ciclo, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($proyecto_ciclo->pci_cod);
				$ExportDoc->ExportCaption($proyecto_ciclo->pci_nom);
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
				$proyecto_ciclo->CssClass = "";
				$proyecto_ciclo->CssStyle = "";
				$proyecto_ciclo->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($proyecto_ciclo->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('pci_cod', $proyecto_ciclo->pci_cod->ExportValue($proyecto_ciclo->Export, $proyecto_ciclo->ExportOriginalValue));
					$XmlDoc->AddField('pci_nom', $proyecto_ciclo->pci_nom->ExportValue($proyecto_ciclo->Export, $proyecto_ciclo->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($proyecto_ciclo->pci_cod);
					$ExportDoc->ExportField($proyecto_ciclo->pci_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($proyecto_ciclo->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($proyecto_ciclo->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($proyecto_ciclo->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($proyecto_ciclo->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($proyecto_ciclo->ExportReturnUrl());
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
