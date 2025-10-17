<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "cadenainfo.php" ?>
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
$cadena_delete = new ccadena_delete();
$Page =& $cadena_delete;

// Page init
$cadena_delete->Page_Init();

// Page main
$cadena_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var cadena_delete = new ew_Page("cadena_delete");

// page properties
cadena_delete.PageID = "delete"; // page ID
cadena_delete.FormID = "fcadenadelete"; // form ID
var EW_PAGE_ID = cadena_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
cadena_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
cadena_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
cadena_delete.ValidateRequired = false; // no JavaScript validation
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
<?php

// Load records for display
if ($rs = $cadena_delete->LoadRecordset())
	$cadena_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($cadena_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$cadena_delete->Page_Terminate("cadenalist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $cadena->TableCaption() ?><br><br>
<a href="<?php echo $cadena->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$cadena_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="cadena">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($cadena_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $cadena->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $cadena->cad_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $cadena->cd_pgr_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $cadena->cad_nom->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$cadena_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$cadena_delete->lRecCnt++;

	// Set row properties
	$cadena->CssClass = "";
	$cadena->CssStyle = "";
	$cadena->RowAttrs = array();
	$cadena->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$cadena_delete->LoadRowValues($rs);

	// Render row
	$cadena_delete->RenderRow();
?>
	<tr<?php echo $cadena->RowAttributes() ?>>
		<td<?php echo $cadena->cad_cod->CellAttributes() ?>>
<div<?php echo $cadena->cad_cod->ViewAttributes() ?>><?php echo $cadena->cad_cod->ListViewValue() ?></div></td>
		<td<?php echo $cadena->cd_pgr_cod->CellAttributes() ?>>
<div<?php echo $cadena->cd_pgr_cod->ViewAttributes() ?>><?php echo $cadena->cd_pgr_cod->ListViewValue() ?></div></td>
		<td<?php echo $cadena->cad_nom->CellAttributes() ?>>
<div<?php echo $cadena->cad_nom->ViewAttributes() ?>><?php echo $cadena->cad_nom->ListViewValue() ?></div></td>
	</tr>
<?php
	$rs->MoveNext();
}
$rs->Close();
?>
</tbody>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="Action" id="Action" value="<?php echo ew_BtnCaption($Language->Phrase("DeleteBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$cadena_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class ccadena_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'cadena';

	// Page object name
	var $PageObjName = 'cadena_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $cadena;
		if ($cadena->UseTokenInUrl) $PageUrl .= "t=" . $cadena->TableVar . "&"; // Add page token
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
		global $objForm, $cadena;
		if ($cadena->UseTokenInUrl) {
			if ($objForm)
				return ($cadena->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($cadena->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccadena_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (cadena)
		$GLOBALS["cadena"] = new ccadena();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'cadena', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $cadena;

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
	var $lTotalRecs = 0;
	var $lRecCnt;
	var $arRecKeys = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $cadena;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["cad_cod"] <> "") {
			$cadena->cad_cod->setQueryStringValue($_GET["cad_cod"]);
			if (!is_numeric($cadena->cad_cod->QueryStringValue))
				$this->Page_Terminate("cadenalist.php"); // Prevent SQL injection, exit
			$sKey .= $cadena->cad_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if ($bSingleDelete) {
			$nKeySelected = 1; // Set up key selected count
			$this->arRecKeys[0] = $sKey;
		} else {
			if (isset($_POST["key_m"])) { // Key in form
				$nKeySelected = count($_POST["key_m"]); // Set up key selected count
				$this->arRecKeys = ew_StripSlashes($_POST["key_m"]);
			}
		}
		if ($nKeySelected <= 0)
			$this->Page_Terminate("cadenalist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("cadenalist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`cad_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in cadena class, cadenainfo.php

		$cadena->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$cadena->CurrentAction = $_POST["a_delete"];
		} else {
			$cadena->CurrentAction = "I"; // Display record
		}
		switch ($cadena->CurrentAction) {
			case "D": // Delete
				$cadena->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($cadena->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $cadena;
		$DeleteRows = TRUE;
		$sWrkFilter = $cadena->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in cadena class, cadenainfo.php

		$cadena->CurrentFilter = $sWrkFilter;
		$sSql = $cadena->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE) {
			return FALSE;
		} elseif ($rs->EOF) {
			$this->setMessage($Language->Phrase("NoRecord")); // No record found
			$rs->Close();
			return FALSE;
		}
		$conn->BeginTrans();

		// Clone old rows
		$rsold = ($rs) ? $rs->GetRows() : array();
		if ($rs)
			$rs->Close();

		// Call row deleting event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$DeleteRows = $cadena->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['cad_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($cadena->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($cadena->CancelMessage <> "") {
				$this->setMessage($cadena->CancelMessage);
				$cadena->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("DeleteCancelled"));
			}
		}
		if ($DeleteRows) {
			$conn->CommitTrans(); // Commit the changes
		} else {
			$conn->RollbackTrans(); // Rollback changes
		}

		// Call Row Deleted event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$cadena->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $cadena;

		// Call Recordset Selecting event
		$cadena->Recordset_Selecting($cadena->CurrentFilter);

		// Load List page SQL
		$sSql = $cadena->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$cadena->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $cadena;
		$sFilter = $cadena->KeyFilter();

		// Call Row Selecting event
		$cadena->Row_Selecting($sFilter);

		// Load SQL based on filter
		$cadena->CurrentFilter = $sFilter;
		$sSql = $cadena->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$cadena->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $cadena;
		$cadena->cad_cod->setDbValue($rs->fields('cad_cod'));
		$cadena->cd_pgr_cod->setDbValue($rs->fields('cd_pgr_cod'));
		$cadena->cad_nom->setDbValue($rs->fields('cad_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $cadena;

		// Initialize URLs
		// Call Row_Rendering event

		$cadena->Row_Rendering();

		// Common render codes for all row types
		// cad_cod

		$cadena->cad_cod->CellCssStyle = ""; $cadena->cad_cod->CellCssClass = "";
		$cadena->cad_cod->CellAttrs = array(); $cadena->cad_cod->ViewAttrs = array(); $cadena->cad_cod->EditAttrs = array();

		// cd_pgr_cod
		$cadena->cd_pgr_cod->CellCssStyle = ""; $cadena->cd_pgr_cod->CellCssClass = "";
		$cadena->cd_pgr_cod->CellAttrs = array(); $cadena->cd_pgr_cod->ViewAttrs = array(); $cadena->cd_pgr_cod->EditAttrs = array();

		// cad_nom
		$cadena->cad_nom->CellCssStyle = ""; $cadena->cad_nom->CellCssClass = "";
		$cadena->cad_nom->CellAttrs = array(); $cadena->cad_nom->ViewAttrs = array(); $cadena->cad_nom->EditAttrs = array();
		if ($cadena->RowType == EW_ROWTYPE_VIEW) { // View row

			// cad_cod
			$cadena->cad_cod->ViewValue = $cadena->cad_cod->CurrentValue;
			$cadena->cad_cod->CssStyle = "";
			$cadena->cad_cod->CssClass = "";
			$cadena->cad_cod->ViewCustomAttributes = "";

			// cd_pgr_cod
			if (strval($cadena->cd_pgr_cod->CurrentValue) <> "") {
				$sFilterWrk = "`pgr_cod` = " . ew_AdjustSql($cadena->cd_pgr_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `pgr_nom` FROM `programa`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$cadena->cd_pgr_cod->ViewValue = $rswrk->fields('pgr_nom');
					$rswrk->Close();
				} else {
					$cadena->cd_pgr_cod->ViewValue = $cadena->cd_pgr_cod->CurrentValue;
				}
			} else {
				$cadena->cd_pgr_cod->ViewValue = NULL;
			}
			$cadena->cd_pgr_cod->CssStyle = "";
			$cadena->cd_pgr_cod->CssClass = "";
			$cadena->cd_pgr_cod->ViewCustomAttributes = "";

			// cad_nom
			$cadena->cad_nom->ViewValue = $cadena->cad_nom->CurrentValue;
			$cadena->cad_nom->CssStyle = "";
			$cadena->cad_nom->CssClass = "";
			$cadena->cad_nom->ViewCustomAttributes = "";

			// cad_cod
			$cadena->cad_cod->HrefValue = "";
			$cadena->cad_cod->TooltipValue = "";

			// cd_pgr_cod
			$cadena->cd_pgr_cod->HrefValue = "";
			$cadena->cd_pgr_cod->TooltipValue = "";

			// cad_nom
			$cadena->cad_nom->HrefValue = "";
			$cadena->cad_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($cadena->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$cadena->Row_Rendered();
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
}
?>
