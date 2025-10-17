<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "provinciainfo.php" ?>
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
$provincia_list = new cprovincia_list();
$Page =& $provincia_list;

// Page init
$provincia_list->Page_Init();

// Page main
$provincia_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($provincia->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var provincia_list = new ew_Page("provincia_list");

// page properties
provincia_list.PageID = "list"; // page ID
provincia_list.FormID = "fprovincialist"; // form ID
var EW_PAGE_ID = provincia_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
provincia_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
provincia_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
provincia_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($provincia->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$provincia_list->lTotalRecs = $provincia->SelectRecordCount();
	} else {
		if ($rs = $provincia_list->LoadRecordset())
			$provincia_list->lTotalRecs = $rs->RecordCount();
	}
	$provincia_list->lStartRec = 1;
	if ($provincia_list->lDisplayRecs <= 0 || ($provincia->Export <> "" && $provincia->ExportAll)) // Display all records
		$provincia_list->lDisplayRecs = $provincia_list->lTotalRecs;
	if (!($provincia->Export <> "" && $provincia->ExportAll))
		$provincia_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $provincia_list->LoadRecordset($provincia_list->lStartRec-1, $provincia_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $provincia->TableCaption() ?>
<?php if ($provincia->Export == "" && $provincia->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $provincia_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $provincia_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $provincia_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $provincia_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($provincia->Export == "" && $provincia->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(provincia_list);" style="text-decoration: none;"><img id="provincia_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="provincia_list_SearchPanel">
<form name="fprovincialistsrch" id="fprovincialistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="provincia">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($provincia->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $provincia_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($provincia->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($provincia->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($provincia->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$provincia_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fprovincialist" id="fprovincialist" class="ewForm" action="" method="post">
<div id="gmp_provincia" class="ewGridMiddlePanel">
<?php if ($provincia_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $provincia->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$provincia_list->RenderListOptions();

// Render list options (header, left)
$provincia_list->ListOptions->Render("header", "left");
?>
<?php if ($provincia->prv_dep_cod->Visible) { // prv_dep_cod ?>
	<?php if ($provincia->SortUrl($provincia->prv_dep_cod) == "") { ?>
		<td><?php echo $provincia->prv_dep_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $provincia->SortUrl($provincia->prv_dep_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $provincia->prv_dep_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($provincia->prv_dep_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($provincia->prv_dep_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($provincia->prv_cod->Visible) { // prv_cod ?>
	<?php if ($provincia->SortUrl($provincia->prv_cod) == "") { ?>
		<td><?php echo $provincia->prv_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $provincia->SortUrl($provincia->prv_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $provincia->prv_cod->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($provincia->prv_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($provincia->prv_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($provincia->prv_nom->Visible) { // prv_nom ?>
	<?php if ($provincia->SortUrl($provincia->prv_nom) == "") { ?>
		<td><?php echo $provincia->prv_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $provincia->SortUrl($provincia->prv_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $provincia->prv_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($provincia->prv_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($provincia->prv_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($provincia->prv_pob->Visible) { // prv_pob ?>
	<?php if ($provincia->SortUrl($provincia->prv_pob) == "") { ?>
		<td><?php echo $provincia->prv_pob->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $provincia->SortUrl($provincia->prv_pob) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $provincia->prv_pob->FldCaption() ?></td><td style="width: 10px;"><?php if ($provincia->prv_pob->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($provincia->prv_pob->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($provincia->prv_hom->Visible) { // prv_hom ?>
	<?php if ($provincia->SortUrl($provincia->prv_hom) == "") { ?>
		<td><?php echo $provincia->prv_hom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $provincia->SortUrl($provincia->prv_hom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $provincia->prv_hom->FldCaption() ?></td><td style="width: 10px;"><?php if ($provincia->prv_hom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($provincia->prv_hom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($provincia->prv_muj->Visible) { // prv_muj ?>
	<?php if ($provincia->SortUrl($provincia->prv_muj) == "") { ?>
		<td><?php echo $provincia->prv_muj->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $provincia->SortUrl($provincia->prv_muj) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $provincia->prv_muj->FldCaption() ?></td><td style="width: 10px;"><?php if ($provincia->prv_muj->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($provincia->prv_muj->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($provincia->prv_viv->Visible) { // prv_viv ?>
	<?php if ($provincia->SortUrl($provincia->prv_viv) == "") { ?>
		<td><?php echo $provincia->prv_viv->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $provincia->SortUrl($provincia->prv_viv) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $provincia->prv_viv->FldCaption() ?></td><td style="width: 10px;"><?php if ($provincia->prv_viv->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($provincia->prv_viv->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$provincia_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($provincia->ExportAll && $provincia->Export <> "") {
	$provincia_list->lStopRec = $provincia_list->lTotalRecs;
} else {
	$provincia_list->lStopRec = $provincia_list->lStartRec + $provincia_list->lDisplayRecs - 1; // Set the last record to display
}
$provincia_list->lRecCount = $provincia_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $provincia_list->lStartRec > 1)
		$rs->Move($provincia_list->lStartRec - 1);
}

// Initialize aggregate
$provincia->RowType = EW_ROWTYPE_AGGREGATEINIT;
$provincia_list->RenderRow();
$provincia_list->lRowCnt = 0;
while (($provincia->CurrentAction == "gridadd" || !$rs->EOF) &&
	$provincia_list->lRecCount < $provincia_list->lStopRec) {
	$provincia_list->lRecCount++;
	if (intval($provincia_list->lRecCount) >= intval($provincia_list->lStartRec)) {
		$provincia_list->lRowCnt++;

	// Init row class and style
	$provincia->CssClass = "";
	$provincia->CssStyle = "";
	$provincia->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($provincia->CurrentAction == "gridadd") {
		$provincia_list->LoadDefaultValues(); // Load default values
	} else {
		$provincia_list->LoadRowValues($rs); // Load row values
	}
	$provincia->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$provincia_list->RenderRow();

	// Render list options
	$provincia_list->RenderListOptions();
?>
	<tr<?php echo $provincia->RowAttributes() ?>>
<?php

// Render list options (body, left)
$provincia_list->ListOptions->Render("body", "left");
?>
	<?php if ($provincia->prv_dep_cod->Visible) { // prv_dep_cod ?>
		<td<?php echo $provincia->prv_dep_cod->CellAttributes() ?>>
<div<?php echo $provincia->prv_dep_cod->ViewAttributes() ?>><?php echo $provincia->prv_dep_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($provincia->prv_cod->Visible) { // prv_cod ?>
		<td<?php echo $provincia->prv_cod->CellAttributes() ?>>
<div<?php echo $provincia->prv_cod->ViewAttributes() ?>><?php echo $provincia->prv_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($provincia->prv_nom->Visible) { // prv_nom ?>
		<td<?php echo $provincia->prv_nom->CellAttributes() ?>>
<div<?php echo $provincia->prv_nom->ViewAttributes() ?>><?php echo $provincia->prv_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($provincia->prv_pob->Visible) { // prv_pob ?>
		<td<?php echo $provincia->prv_pob->CellAttributes() ?>>
<div<?php echo $provincia->prv_pob->ViewAttributes() ?>><?php echo $provincia->prv_pob->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($provincia->prv_hom->Visible) { // prv_hom ?>
		<td<?php echo $provincia->prv_hom->CellAttributes() ?>>
<div<?php echo $provincia->prv_hom->ViewAttributes() ?>><?php echo $provincia->prv_hom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($provincia->prv_muj->Visible) { // prv_muj ?>
		<td<?php echo $provincia->prv_muj->CellAttributes() ?>>
<div<?php echo $provincia->prv_muj->ViewAttributes() ?>><?php echo $provincia->prv_muj->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($provincia->prv_viv->Visible) { // prv_viv ?>
		<td<?php echo $provincia->prv_viv->CellAttributes() ?>>
<div<?php echo $provincia->prv_viv->ViewAttributes() ?>><?php echo $provincia->prv_viv->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$provincia_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($provincia->CurrentAction <> "gridadd")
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
<?php if ($provincia->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($provincia->CurrentAction <> "gridadd" && $provincia->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($provincia_list->Pager)) $provincia_list->Pager = new cPrevNextPager($provincia_list->lStartRec, $provincia_list->lDisplayRecs, $provincia_list->lTotalRecs) ?>
<?php if ($provincia_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($provincia_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $provincia_list->PageUrl() ?>start=<?php echo $provincia_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($provincia_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $provincia_list->PageUrl() ?>start=<?php echo $provincia_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $provincia_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($provincia_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $provincia_list->PageUrl() ?>start=<?php echo $provincia_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($provincia_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $provincia_list->PageUrl() ?>start=<?php echo $provincia_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $provincia_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $provincia_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $provincia_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $provincia_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($provincia_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($provincia_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="provincia">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($provincia_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($provincia_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($provincia_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($provincia->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($provincia_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $provincia_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($provincia->Export == "" && $provincia->CurrentAction == "") { ?>
<?php } ?>
<?php if ($provincia->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$provincia_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cprovincia_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'provincia';

	// Page object name
	var $PageObjName = 'provincia_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $provincia;
		if ($provincia->UseTokenInUrl) $PageUrl .= "t=" . $provincia->TableVar . "&"; // Add page token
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
		global $objForm, $provincia;
		if ($provincia->UseTokenInUrl) {
			if ($objForm)
				return ($provincia->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($provincia->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cprovincia_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (provincia)
		$GLOBALS["provincia"] = new cprovincia();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["provincia"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "provinciadelete.php";
		$this->MultiUpdateUrl = "provinciaupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'provincia', TRUE);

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
		global $provincia;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$provincia->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$provincia->Export = $_POST["exporttype"];
		} else {
			$provincia->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $provincia->Export; // Get export parameter, used in header
		$gsExportFile = $provincia->TableVar; // Get export file, used in header
		if ($provincia->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($provincia->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $provincia;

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
			$provincia->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($provincia->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $provincia->getRecordsPerPage(); // Restore from Session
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
		$provincia->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$provincia->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$provincia->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $provincia->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$provincia->setSessionWhere($sFilter);
		$provincia->CurrentFilter = "";

		// Export data only
		if (in_array($provincia->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($provincia->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $provincia;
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
			$provincia->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$provincia->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $provincia;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $provincia->prv_cod, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $provincia->prv_nom, $Keyword);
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
		global $Security, $provincia;
		$sSearchStr = "";
		$sSearchKeyword = $provincia->BasicSearchKeyword;
		$sSearchType = $provincia->BasicSearchType;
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
			$provincia->setSessionBasicSearchKeyword($sSearchKeyword);
			$provincia->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $provincia;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$provincia->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $provincia;
		$provincia->setSessionBasicSearchKeyword("");
		$provincia->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $provincia;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$provincia->BasicSearchKeyword = $provincia->getSessionBasicSearchKeyword();
			$provincia->BasicSearchType = $provincia->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $provincia;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$provincia->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$provincia->CurrentOrderType = @$_GET["ordertype"];
			$provincia->UpdateSort($provincia->prv_dep_cod); // prv_dep_cod
			$provincia->UpdateSort($provincia->prv_cod); // prv_cod
			$provincia->UpdateSort($provincia->prv_nom); // prv_nom
			$provincia->UpdateSort($provincia->prv_pob); // prv_pob
			$provincia->UpdateSort($provincia->prv_hom); // prv_hom
			$provincia->UpdateSort($provincia->prv_muj); // prv_muj
			$provincia->UpdateSort($provincia->prv_viv); // prv_viv
			$provincia->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $provincia;
		$sOrderBy = $provincia->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($provincia->SqlOrderBy() <> "") {
				$sOrderBy = $provincia->SqlOrderBy();
				$provincia->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $provincia;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$provincia->setSessionOrderBy($sOrderBy);
				$provincia->prv_dep_cod->setSort("");
				$provincia->prv_cod->setSort("");
				$provincia->prv_nom->setSort("");
				$provincia->prv_pob->setSort("");
				$provincia->prv_hom->setSort("");
				$provincia->prv_muj->setSort("");
				$provincia->prv_viv->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$provincia->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $provincia;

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
		if ($provincia->Export <> "" ||
			$provincia->CurrentAction == "gridadd" ||
			$provincia->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $provincia;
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
		global $Security, $Language, $provincia;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $provincia;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$provincia->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$provincia->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $provincia->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$provincia->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$provincia->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$provincia->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $provincia;
		$provincia->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$provincia->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $provincia;

		// Call Recordset Selecting event
		$provincia->Recordset_Selecting($provincia->CurrentFilter);

		// Load List page SQL
		$sSql = $provincia->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$provincia->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $provincia;
		$sFilter = $provincia->KeyFilter();

		// Call Row Selecting event
		$provincia->Row_Selecting($sFilter);

		// Load SQL based on filter
		$provincia->CurrentFilter = $sFilter;
		$sSql = $provincia->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$provincia->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $provincia;
		$provincia->prv_dep_cod->setDbValue($rs->fields('prv_dep_cod'));
		$provincia->prv_cod->setDbValue($rs->fields('prv_cod'));
		$provincia->prv_nom->setDbValue($rs->fields('prv_nom'));
		$provincia->prv_pob->setDbValue($rs->fields('prv_pob'));
		$provincia->prv_hom->setDbValue($rs->fields('prv_hom'));
		$provincia->prv_muj->setDbValue($rs->fields('prv_muj'));
		$provincia->prv_viv->setDbValue($rs->fields('prv_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $provincia;

		// Initialize URLs
		$this->ViewUrl = $provincia->ViewUrl();
		$this->EditUrl = $provincia->EditUrl();
		$this->InlineEditUrl = $provincia->InlineEditUrl();
		$this->CopyUrl = $provincia->CopyUrl();
		$this->InlineCopyUrl = $provincia->InlineCopyUrl();
		$this->DeleteUrl = $provincia->DeleteUrl();

		// Call Row_Rendering event
		$provincia->Row_Rendering();

		// Common render codes for all row types
		// prv_dep_cod

		$provincia->prv_dep_cod->CellCssStyle = ""; $provincia->prv_dep_cod->CellCssClass = "";
		$provincia->prv_dep_cod->CellAttrs = array(); $provincia->prv_dep_cod->ViewAttrs = array(); $provincia->prv_dep_cod->EditAttrs = array();

		// prv_cod
		$provincia->prv_cod->CellCssStyle = ""; $provincia->prv_cod->CellCssClass = "";
		$provincia->prv_cod->CellAttrs = array(); $provincia->prv_cod->ViewAttrs = array(); $provincia->prv_cod->EditAttrs = array();

		// prv_nom
		$provincia->prv_nom->CellCssStyle = ""; $provincia->prv_nom->CellCssClass = "";
		$provincia->prv_nom->CellAttrs = array(); $provincia->prv_nom->ViewAttrs = array(); $provincia->prv_nom->EditAttrs = array();

		// prv_pob
		$provincia->prv_pob->CellCssStyle = ""; $provincia->prv_pob->CellCssClass = "";
		$provincia->prv_pob->CellAttrs = array(); $provincia->prv_pob->ViewAttrs = array(); $provincia->prv_pob->EditAttrs = array();

		// prv_hom
		$provincia->prv_hom->CellCssStyle = ""; $provincia->prv_hom->CellCssClass = "";
		$provincia->prv_hom->CellAttrs = array(); $provincia->prv_hom->ViewAttrs = array(); $provincia->prv_hom->EditAttrs = array();

		// prv_muj
		$provincia->prv_muj->CellCssStyle = ""; $provincia->prv_muj->CellCssClass = "";
		$provincia->prv_muj->CellAttrs = array(); $provincia->prv_muj->ViewAttrs = array(); $provincia->prv_muj->EditAttrs = array();

		// prv_viv
		$provincia->prv_viv->CellCssStyle = ""; $provincia->prv_viv->CellCssClass = "";
		$provincia->prv_viv->CellAttrs = array(); $provincia->prv_viv->ViewAttrs = array(); $provincia->prv_viv->EditAttrs = array();
		if ($provincia->RowType == EW_ROWTYPE_VIEW) { // View row

			// prv_dep_cod
			if (strval($provincia->prv_dep_cod->CurrentValue) <> "") {
				$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($provincia->prv_dep_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$provincia->prv_dep_cod->ViewValue = $rswrk->fields('dep_nom');
					$rswrk->Close();
				} else {
					$provincia->prv_dep_cod->ViewValue = $provincia->prv_dep_cod->CurrentValue;
				}
			} else {
				$provincia->prv_dep_cod->ViewValue = NULL;
			}
			$provincia->prv_dep_cod->CssStyle = "";
			$provincia->prv_dep_cod->CssClass = "";
			$provincia->prv_dep_cod->ViewCustomAttributes = "";

			// prv_cod
			$provincia->prv_cod->ViewValue = $provincia->prv_cod->CurrentValue;
			$provincia->prv_cod->CssStyle = "";
			$provincia->prv_cod->CssClass = "";
			$provincia->prv_cod->ViewCustomAttributes = "";

			// prv_nom
			$provincia->prv_nom->ViewValue = $provincia->prv_nom->CurrentValue;
			$provincia->prv_nom->CssStyle = "";
			$provincia->prv_nom->CssClass = "";
			$provincia->prv_nom->ViewCustomAttributes = "";

			// prv_pob
			$provincia->prv_pob->ViewValue = $provincia->prv_pob->CurrentValue;
			$provincia->prv_pob->CssStyle = "";
			$provincia->prv_pob->CssClass = "";
			$provincia->prv_pob->ViewCustomAttributes = "";

			// prv_hom
			$provincia->prv_hom->ViewValue = $provincia->prv_hom->CurrentValue;
			$provincia->prv_hom->CssStyle = "";
			$provincia->prv_hom->CssClass = "";
			$provincia->prv_hom->ViewCustomAttributes = "";

			// prv_muj
			$provincia->prv_muj->ViewValue = $provincia->prv_muj->CurrentValue;
			$provincia->prv_muj->CssStyle = "";
			$provincia->prv_muj->CssClass = "";
			$provincia->prv_muj->ViewCustomAttributes = "";

			// prv_viv
			$provincia->prv_viv->ViewValue = $provincia->prv_viv->CurrentValue;
			$provincia->prv_viv->CssStyle = "";
			$provincia->prv_viv->CssClass = "";
			$provincia->prv_viv->ViewCustomAttributes = "";

			// prv_dep_cod
			$provincia->prv_dep_cod->HrefValue = "";
			$provincia->prv_dep_cod->TooltipValue = "";

			// prv_cod
			$provincia->prv_cod->HrefValue = "";
			$provincia->prv_cod->TooltipValue = "";

			// prv_nom
			$provincia->prv_nom->HrefValue = "";
			$provincia->prv_nom->TooltipValue = "";

			// prv_pob
			$provincia->prv_pob->HrefValue = "";
			$provincia->prv_pob->TooltipValue = "";

			// prv_hom
			$provincia->prv_hom->HrefValue = "";
			$provincia->prv_hom->TooltipValue = "";

			// prv_muj
			$provincia->prv_muj->HrefValue = "";
			$provincia->prv_muj->TooltipValue = "";

			// prv_viv
			$provincia->prv_viv->HrefValue = "";
			$provincia->prv_viv->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($provincia->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$provincia->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $provincia;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $provincia->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($provincia->ExportAll) {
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
		if ($provincia->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($provincia, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($provincia->prv_dep_cod);
				$ExportDoc->ExportCaption($provincia->prv_cod);
				$ExportDoc->ExportCaption($provincia->prv_nom);
				$ExportDoc->ExportCaption($provincia->prv_pob);
				$ExportDoc->ExportCaption($provincia->prv_hom);
				$ExportDoc->ExportCaption($provincia->prv_muj);
				$ExportDoc->ExportCaption($provincia->prv_viv);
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
				$provincia->CssClass = "";
				$provincia->CssStyle = "";
				$provincia->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($provincia->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('prv_dep_cod', $provincia->prv_dep_cod->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
					$XmlDoc->AddField('prv_cod', $provincia->prv_cod->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
					$XmlDoc->AddField('prv_nom', $provincia->prv_nom->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
					$XmlDoc->AddField('prv_pob', $provincia->prv_pob->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
					$XmlDoc->AddField('prv_hom', $provincia->prv_hom->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
					$XmlDoc->AddField('prv_muj', $provincia->prv_muj->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
					$XmlDoc->AddField('prv_viv', $provincia->prv_viv->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($provincia->prv_dep_cod);
					$ExportDoc->ExportField($provincia->prv_cod);
					$ExportDoc->ExportField($provincia->prv_nom);
					$ExportDoc->ExportField($provincia->prv_pob);
					$ExportDoc->ExportField($provincia->prv_hom);
					$ExportDoc->ExportField($provincia->prv_muj);
					$ExportDoc->ExportField($provincia->prv_viv);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($provincia->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($provincia->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($provincia->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($provincia->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($provincia->ExportReturnUrl());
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
